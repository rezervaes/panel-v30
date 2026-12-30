<?php

namespace Tests\Feature\API\Evento;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SwitchEventoTest extends TestCase
{
    use RefreshDatabase;

    public function test_estado_del_evento_y_visibilidad_de_entradas(): void
    {
        $user = User::create(['nombre' => 'Ana', 'apellido' => 'Gil', 'email' => 'ana@example.com', 'password' => 'prueba']);
        $negocio = $user->negocios()->create([
            'nombre' => 'Taller', 'direccion' => 'Mayor 1', 'c_postal' => '03001', 'ciudad' => 'Alicante',
        ]);
        $evento = $negocio->eventos()->create([
            'nombre' => 'Curso', 'descripcion' => 'Taller', 'fecha' => '2030-07-12 18:30:00', 'lugar' => 'Sala',
        ]);
        $this->withoutVite()->actingAs($user);
        foreach (['1', '0'] as $valor) {
            $this->post(route('api.evento.update', $evento), [
                '_method' => 'PUT', 'estado' => $valor, 'fecha' => '2030-07-12', 'hora' => '18:30',
            ])->assertSuccessful();
            $this->assertSame((bool) $valor, $evento->refresh()->estado);
            $this->post(route('api.evento.entrada.store', $evento), [
                'nombre' => 'Entrada '.$valor, 'descripcion' => 'General', 'precio' => '10', 'visible' => $valor,
            ])->assertSuccessful();
            $entrada = $evento->entradas()->where('nombre', 'Entrada '.$valor)->sole();
            $this->assertSame((bool) $valor, $entrada->visible);
            $page = $this->get(route('single.evento', $evento))->assertOk();
            $page->assertSeeText($valor ? 'Público' : 'Inactivo');
            $this->assertSame((int) $valor, preg_match('/<input[^>]*name="estado"[^>]*type="checkbox"[^>]*\bchecked\b/', $page->getContent()));
        }
    }
}
