<?php

namespace Tests\Feature\API\Evento;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservaEventoTest extends TestCase
{
    use RefreshDatabase;

    public function test_capitaliza_nombre_y_apellido_sin_modificar_el_correo(): void
    {
        $user = User::create(['nombre' => 'Ana', 'apellido' => 'Gil', 'email' => 'ana@example.com', 'password' => 'prueba']);
        $negocio = $user->negocios()->create([
            'nombre' => 'Taller', 'direccion' => 'Mayor 1', 'c_postal' => '03001', 'ciudad' => 'Alicante',
        ]);
        $evento = $negocio->eventos()->create([
            'nombre' => 'Curso', 'descripcion' => 'Taller', 'fecha' => '2030-07-12 18:30:00', 'lugar' => 'Sala',
        ]);
        $entrada = $evento->entradas()->create(['nombre' => 'General', 'precio' => 10]);
        $this->actingAs($user)->postJson(route('api.evento.reserva.store', $evento), [
            'entrada' => $entrada->uuid,
            'cantidad' => 1,
            'cliente' => ['nombre' => 'josé luis', 'apellido' => 'garcía pérez', 'email' => 'Cliente@example.com'],
        ])->assertSuccessful();

        $this->assertEquals([
            'nombre' => 'José Luis', 'apellido' => 'García Pérez', 'email' => 'Cliente@example.com',
        ], $evento->reservas()->sole()->cliente);
    }
}
