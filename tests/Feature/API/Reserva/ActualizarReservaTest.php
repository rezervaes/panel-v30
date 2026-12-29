<?php

namespace Tests\Feature\API\Reserva;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActualizarReservaTest extends TestCase
{
    use RefreshDatabase;

    public function test_editar_horario_desde_el_calendario(): void
    {
        $datos = ['nombre' => 'Ana', 'apellido' => 'Gil', 'password' => 'prueba'];
        $usuario = User::create($datos + ['email' => 'ana@example.com']);
        $negocio = $usuario->negocios()->create([
            'nombre' => 'Taller', 'direccion' => 'Mayor 1', 'c_postal' => '03001', 'ciudad' => 'Alicante',
        ]);
        $reserva = $negocio->reservas()->create([
            'inicio' => '2030-04-10 10:00:00', 'fin' => '2030-04-10 10:45:00',
        ]);
        $url = route('api.reserva.servicio.update', $reserva);
        $html = $this->actingAs($usuario)->getJson($url)->assertOk()->json('reserva');
        $this->assertStringContainsString('value="2030-04-10"', $html);
        $this->assertStringContainsString('method="POST"', $html);

        $form = ['_method' => 'PUT', 'estado' => 'confirmado', 'fecha' => '2030-04-11', 'hora' => ['inicio' => '23:30']];
        $this->post($url, $form)->assertOk();
        $this->assertDatabaseHas('ser_reservas', [
            'id' => $reserva->id, 'inicio' => '2030-04-11 23:30:00', 'fin' => '2030-04-12 00:15:00',
        ]);

        $this->assertSame('confirmado', $reserva->fresh()->estado);
        $html = $this->getJson($url)->assertOk()->json('reserva');
        $this->assertStringContainsString('value="confirmado" selected', $html);

        $form['estado'] = 'terminado';
        $form['hora'] = ['inicio' => '11:00', 'fin' => '12:30'];
        $this->post($url, $form)->assertOk();
        $this->assertSame('terminado', $reserva->fresh()->estado);
        $this->postJson($url, ['estado' => 'otro'] + $form)->assertJsonValidationErrors('estado');
        $form['hora']['fin'] = '09:00';
        $this->post($url, $form, ['Accept' => 'application/json'])->assertJsonValidationErrors('hora.fin');

        $this->actingAs(User::create($datos + ['email' => 'otro@example.com']));
        $this->getJson($url)->assertNotFound();
        $this->post($url, $form)->assertNotFound();
        $this->assertDatabaseHas('ser_reservas', [
            'id' => $reserva->id, 'inicio' => '2030-04-11 11:00:00', 'fin' => '2030-04-11 12:30:00',
        ]);
    }
}
