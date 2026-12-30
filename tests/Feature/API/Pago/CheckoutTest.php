<?php

namespace Tests\Feature\API\Pago;

use App\Models\Pagos\Pago;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Stripe\Checkout\Session;
use Stripe\Service\Checkout\SessionService;
use Stripe\StripeClient;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guarda_y_devuelve_el_resumen_de_checkout(): void
    {
        $user = User::create(['nombre' => 'Ana', 'apellido' => 'Gil', 'email' => 'ana@example.com', 'password' => 'prueba']);
        $negocio = $user->negocios()->create([
            'nombre' => 'Taller', 'direccion' => 'Mayor 1', 'c_postal' => '03001', 'ciudad' => 'Alicante',
        ]);
        $datos = [
            'id' => 'cs_test_123', 'url' => 'https://example.com/checkout',
            'status' => 'open', 'payment_status' => 'unpaid', 'amount_total' => 1250,
            'currency' => 'eur', 'created' => 1800000000, 'expires_at' => 1800086400, 'livemode' => false,
        ];
        $sessions = $this->createMock(SessionService::class);
        $sessions->expects($this->once())->method('create')->willReturnCallback(function ($params) use ($datos) {
            $this->assertSame(1250, $params['line_items'][0]['price_data']['unit_amount']);

            return Session::constructFrom($datos + [
                'client_reference_id' => $params['client_reference_id'], 'client_secret' => 'omitido',
            ]);
        });
        $stripe = $this->createMock(StripeClient::class);
        $stripe->method('__get')->willReturn((object) ['sessions' => $sessions]);
        $this->app->instance(StripeClient::class, $stripe);

        $response = $this->actingAs($user)->postJson(route('api.pago.store'), [
            'negocio' => $negocio->uuid, 'monto' => '12.50', 'referencia' => 'Corte',
            'cliente' => ['nombre' => 'Eva', 'apellido' => 'Gil', 'email' => 'eva@example.com'],
        ])->assertOk()->assertJsonPath('url', $datos['url']);

        $pago = Pago::sole();
        $this->assertEquals($datos + ['client_reference_id' => $pago->uuid], $pago->checkout);
        $this->assertSame($pago->checkout, $response->json('checkout'));
    }
}
