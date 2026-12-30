<?php

namespace Tests\Feature\API\Evento;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CrearEventoTest extends TestCase
{
    use RefreshDatabase;

    public function test_crear_evento_desde_el_panel(): void
    {
        $disk = Storage::fake('public');
        $persona = ['nombre' => 'Ana', 'apellido' => 'Gil', 'password' => 'prueba'];
        $user = User::create($persona + ['email' => 'ana@example.com']);
        $negocio = $user->negocios()->create([
            'nombre' => 'Taller', 'direccion' => 'Mayor 1', 'c_postal' => '03001', 'ciudad' => 'Alicante',
        ]);
        $url = route('api.evento.store');
        $datos = [
            'negocio' => $negocio->uuid, 'nombre' => 'Cerámica', 'descripcion' => 'Curso de iniciación',
            'lugar' => 'Sala Norte', 'fecha' => '2030-07-12', 'hora' => '18:30',
        ];
        $this->withoutVite()->actingAs($user)->get(route('modulo.eventos'))
            ->assertOk()->assertSee('id="crear_evento"', false)->assertSee($url);
        $this->postJson($url, ['hora' => '25:01'] + $datos)->assertJsonValidationErrors('hora');
        $this->post($url, $datos + [
            'icono' => UploadedFile::fake()->image('icono.png'),
            'banner' => UploadedFile::fake()->image('banner.jpg'), 'estado' => '1',
        ])->assertCreated()->assertJsonPath('data.estado', true);
        $evento = $negocio->eventos()->sole();
        $disk->assertExists([$evento->icono, $evento->banner]);
        $this->get(route('modulo.eventos'))->assertOk()->assertSeeText('Cerámica')->assertSeeText('12/07/2030 18:30');
        $editar = route('api.evento.update', $evento);
        $this->post($editar, [
            '_method' => 'PUT', 'icono' => UploadedFile::fake()->image('nuevo.jpg'), 'banner' => null,
        ])->assertSuccessful();
        $disk->assertMissing($evento->icono);
        $this->assertSame($evento->banner, $evento->fresh()->banner);
        $evento->refresh();
        $disk->assertExists([$evento->icono, $evento->banner]);

        $this->post($editar, [
            '_method' => 'PUT', 'banner' => UploadedFile::fake()->image('nuevo.png'),
        ])->assertSuccessful();
        $disk->assertMissing($evento->banner);
        $this->assertSame($evento->icono, $evento->fresh()->icono);
        $evento->refresh();
        $this->patchJson($editar, ['nombre' => 'Nuevo nombre'])->assertSuccessful();
        $this->assertSame($evento->icono, $evento->fresh()->icono);
        $this->assertSame($evento->banner, $evento->fresh()->banner);
        $disk->assertExists([$evento->icono, $evento->banner]);

        $this->postJson($url, $datos)->assertCreated()->assertJsonPath('data.estado', false);
        $this->actingAs(User::create($persona + ['email' => 'otro@example.com']))
            ->postJson($url, $datos)->assertNotFound();
    }
}
