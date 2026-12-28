<?php

namespace Tests\Feature\API\Negocio;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NegocioTest extends TestCase
{
    use RefreshDatabase;

    private const URL = '/api/v1/negocio';

    private const DATOS = ['nombre' => 'Taller', 'direccion' => 'Mayor 1', 'c_postal' => '03001', 'ciudad' => 'Alicante'];

    private function usuario(string $email = 'a@example.com'): User
    {
        return User::create(['nombre' => 'Ana', 'apellido' => 'Gil', 'email' => $email, 'password' => 'prueba']);
    }

    public function test_formulario_del_panel(): void
    {
        $user = $this->usuario();
        $user->negocios()->create(self::DATOS);
        $this->withoutVite()->actingAs($user)->get('/panel/negocios')
            ->assertOk()->assertSee('crear_negocio')->assertSee('Taller');
    }

    public function test_actualizar_imagenes_del_negocio(): void
    {
        $disk = Storage::fake('public');
        $user = $this->usuario();
        $negocio = $user->negocios()->create(self::DATOS);
        $url = self::URL.'/'.$negocio->uuid;
        $icono = UploadedFile::fake()->image('icono.png');
        $banner = UploadedFile::fake()->image('banner.jpg');

        $this->actingAs($user)->post($url, self::DATOS + [
            '_method' => 'PUT', 'icono' => $icono, 'banner' => $banner,
        ])->assertOk();
        $negocio->refresh();
        $disk->assertExists([$negocio->icono, $negocio->banner]);

        $this->post($url, ['_method' => 'PATCH', 'banner' => UploadedFile::fake()->image('nuevo.jpg')])
            ->assertOk()->assertJsonPath('data.icono', $negocio->icono);
        $disk->assertMissing($negocio->banner);
        $disk->assertExists([$negocio->icono, $negocio->fresh()->banner]);

        $this->patchJson($url, [
            'icono' => UploadedFile::fake()->create('archivo.pdf'),
            'banner' => UploadedFile::fake()->image('grande.png')->size(5001),
        ])->assertJsonValidationErrors(['icono', 'banner']);
    }

    public function test_crud(): void
    {
        $user = $this->usuario();
        $response = $this->actingAs($user)->postJson(self::URL, self::DATOS + ['verificado' => true, 'usuario_id' => 999])
            ->assertCreated()->assertJsonPath('data.verificado', false)->assertJsonPath('data.usuario_id', $user->id);
        $url = self::URL.'/'.$response->json('data.uuid');
        $this->assertDatabaseHas('config_comisiones', ['negocio_id' => $response->json('data.id'), 'usuario_id' => $user->id]);
        $this->getJson(self::URL)->assertJsonCount(1, 'data');
        $this->getJson($url)->assertOk()->assertJsonPath('data.c_postal', '03001');
        $this->patchJson($url, ['nombre' => 'Nuevo'])->assertOk()->assertJsonPath('data.nombre', 'Nuevo');
        $this->putJson($url, self::DATOS)->assertOk();
        $this->deleteJson($url)->assertNoContent();
        $this->assertDatabaseCount('config_comisiones', 0);
        $this->getJson($url)->assertNotFound();
    }

    public function test_acceso_y_validacion(): void
    {
        $this->getJson(self::URL)->assertUnauthorized();
        $negocio = $this->usuario()->negocios()->create(self::DATOS);
        $url = self::URL.'/'.$negocio->uuid;
        $this->actingAs($this->usuario('b@example.com'));
        $this->postJson(self::URL, ['categoria' => 'invalida'])->assertJsonValidationErrors(['nombre', 'direccion', 'ciudad', 'c_postal', 'categoria']);
        $this->getJson(self::URL)->assertJsonCount(0, 'data');
        $this->getJson($url)->assertNotFound();
        $this->patchJson($url, ['nombre' => 'Cambio'])->assertNotFound();
        $this->deleteJson($url)->assertNotFound();
    }

    public function test_conserva_negocios_con_servicios(): void
    {
        $user = $this->usuario();
        $negocio = $user->negocios()->create(self::DATOS);
        $negocio->servicios()->create(['nombre' => 'Revisión', 'descripcion' => 'Anual']);
        $this->actingAs($user)->deleteJson(self::URL.'/'.$negocio->uuid)->assertConflict();
        $this->assertModelExists($negocio);
    }

    public function test_horarios_del_negocio(): void
    {
        $turno = ['dia' => 'thursday', 'inicio' => '09:00', 'fin' => '13:30'];
        $tarde = ['dia' => 'thursday', 'inicio' => '16:00', 'fin' => '20:00'];
        $respuesta = $this->actingAs($this->usuario())->postJson(self::URL, self::DATOS + ['horarios' => [$turno, $tarde]])
            ->assertCreated()->assertJsonCount(2, 'data.horarios')->assertJsonFragment($turno);
        $url = self::URL.'/'.$respuesta->json('data.uuid');
        $this->getJson(self::URL)->assertJsonFragment($tarde);
        $this->getJson($url)->assertJsonFragment($turno);
        $this->patchJson($url, ['nombre' => 'Otro'])->assertJsonCount(2, 'data.horarios');
        $this->patchJson($url, ['horarios' => [$turno, ['dia' => 'lunes', 'inicio' => '12:00', 'fin' => '10:00']]])
            ->assertJsonValidationErrors(['horarios.1.dia', 'horarios.1.fin']);
        $this->patchJson($url, ['horarios' => []])->assertJsonCount(0, 'data.horarios');
        $this->patchJson($url, ['horarios' => [$tarde]])->assertJsonCount(1, 'data.horarios');
        $this->deleteJson($url)->assertNoContent();
        $this->assertDatabaseCount('negocios_horario', 0);
    }

    public function test_horarios_en_el_detalle_del_negocio(): void
    {
        $usuario = $this->usuario();
        $negocio = $usuario->negocios()->create(self::DATOS);
        $negocio->servicios()->create(['nombre' => 'Revisión', 'descripcion' => 'Anual']);
        $url = route('single.negocio', $negocio);
        $this->withoutVite()->actingAs($usuario)->get($url)->assertOk()->assertSeeText('No hay horarios registrados.');

        $negocio->horarios()->createMany([
            ['dia' => 'wednesday', 'inicio' => '10:00', 'fin' => '14:00'],
            ['dia' => 'monday', 'inicio' => '16:00', 'fin' => '20:00'],
            ['dia' => 'monday', 'inicio' => '09:00', 'fin' => '13:00'],
        ]);

        $this->get($url)->assertOk()->assertSeeTextInOrder([
            'Lunes', '09:00 – 13:00', '16:00 – 20:00', 'Miércoles', '10:00 – 14:00',
        ]);
    }

    public function test_modal_para_agregar_una_franja_sin_reemplazar_las_anteriores(): void
    {
        $usuario = $this->usuario();
        $negocio = $usuario->negocios()->create(self::DATOS);
        $url = route('api.negocio.horarios.store', $negocio->uuid);
        $this->withoutVite()->actingAs($usuario)->get(route('single.negocio', $negocio))
            ->assertOk()->assertSee($url)->assertSeeText('Domingo')
            ->assertSee('id="modaltab"', false)
            ->assertSee('id="modal_actualizar_negocio"', false)
            ->assertSee('id="modal_crear_servicio"', false)
            ->assertSee('id="modal_crear_horario"', false)
            ->assertSee('id="modal_verificar_negocio"', false);

        $primera = $negocio->horarios()->create(['dia' => 'monday', 'inicio' => '09:00', 'fin' => '13:00']);
        $datos = ['dia' => 'monday', 'inicio' => '16:00', 'fin' => '19:00'];
        $this->postJson($url, $datos)->assertCreated()->assertJsonFragment($datos);
        $this->assertModelExists($primera);
        $this->postJson($url, ['fin' => '15:00'] + $datos)->assertJsonValidationErrors('fin');
        $this->actingAs($this->usuario('otro@example.com'))->postJson($url, $datos)->assertNotFound();
        $this->assertSame(2, $negocio->horarios()->count());
    }

    public function test_actualiza_servicio_por_uuid_solo_si_es_del_usuario(): void
    {
        $usuario = $this->usuario();
        $servicio = $usuario->negocios()->create(self::DATOS)->servicios()->create([
            'nombre' => 'Corte', 'descripcion' => '', 'duracion' => 30, 'precio' => '15.50',
        ]);
        $url = route('api.servicio.update', ['servicio' => $servicio->uuid]);
        $this->actingAs($usuario)->getJson($url)->assertOk()->assertJsonStructure(['vista']);
        $this->post($url, ['_method' => 'PUT', 'nombre' => 'Nuevo'])->assertSuccessful();
        $this->assertSame('Nuevo', $servicio->fresh()->nombre);

        $this->actingAs($this->usuario('otro@example.com'))->getJson($url)->assertNotFound();
        $this->putJson($url, ['nombre' => 'Otro'])->assertNotFound();
        $this->assertSame('Nuevo', $servicio->fresh()->nombre);
    }

    public function test_crea_servicio_solo_en_el_negocio_propio_de_la_ruta(): void
    {
        $usuario = $this->usuario();
        $negocio = $usuario->negocios()->create(self::DATOS);
        $url = route('api.servicio.store', ['negocio' => $negocio->uuid]);
        $datos = ['nombre' => 'Corte', 'duracion' => '30', 'precio' => '15.50'];
        $this->actingAs($this->usuario('otro@example.com'))->postJson($url, $datos)->assertNotFound();
        $this->actingAs($usuario)->postJson($url, $datos + ['negocio_id' => 999])
            ->assertCreated();
        $this->assertSame('Corte', $negocio->servicios()->sole()->nombre);
        $this->postJson('/api/v1/servicio', $datos + ['negocio' => $negocio->uuid])->assertCreated();
        $this->postJson('/api/v1/servicio', $datos)->assertJsonValidationErrors('negocio');
        $this->postJson('/api/v1/servicio', $datos + ['negocio' => 'incorrecto'])->assertJsonValidationErrors('negocio');
        $this->postJson('/api/v1/servicio?negocio=00000000-0000-4000-8000-000000000000', $datos)->assertNotFound();
        $this->withoutVite()->get(route('single.negocio', $negocio))->assertOk()->assertSee($url)->assertSeeText('Corte');
    }
}
