<?php

namespace Tests\Feature\API\Pago;

use App\Models\Pagos\Pago;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActualizarPagoTest extends TestCase
{
    use RefreshDatabase;

    public function test_editar_cliente_conserva_el_email_y_los_demas_datos(): void
    {
        $datos = ['nombre' => 'Ana', 'apellido' => 'Gil', 'password' => 'prueba'];
        $user = User::create($datos + ['email' => 'ana@example.com']);
        $negocio = $user->negocios()->create([
            'nombre' => 'Taller', 'direccion' => 'Mayor 1', 'c_postal' => '03001', 'ciudad' => 'Alicante',
        ]);
        $fijos = ['email' => 'cliente@example.com', 'telefono' => '123'];
        $pago = Pago::create([
            'negocio_id' => $negocio->id, 'referencia' => 'Original', 'checkout' => [],
            'cliente' => $fijos + ['nombre' => 'Eva', 'apellido' => 'Gil'],
        ]);
        $url = route('api.pago.update', $pago);
        $cliente = ['nombre' => 'Luis', 'apellido' => 'Pérez'];
        $this->actingAs($user)->post($url, [
            '_method' => 'PUT', 'cliente' => $cliente, 'referencia' => 'Nueva',
        ])->assertOk();
        $this->assertEquals($fijos + $cliente, $pago->refresh()->cliente);
        $this->assertSame('Nueva', $pago->referencia);

        $cliente['nombre'] = 'Juan';
        $this->putJson($url, [
            'cliente' => $cliente + ['email' => 'otro@example.com', 'telefono' => '999'],
            'referencia' => 'Nueva',
        ])->assertOk();
        $this->assertEquals($fijos + $cliente, $pago->refresh()->cliente);

        $this->actingAs(User::create($datos + ['email' => 'otro@example.com']))
            ->putJson($url, ['cliente' => $cliente, 'referencia' => 'Ajena'])->assertNotFound();
    }
}
