<?php

namespace Tests\Feature;

use App\Models\Pagos\Pago;
use App\Services\StripeService;
use InvalidArgumentException;
use Mockery;
use Stripe\Checkout\Session;
use Stripe\Service\Checkout\SessionService;
use Stripe\StripeClient;
use Tests\TestCase;

class StripeServiceTest extends TestCase
{
    public function test_creates_checkout_with_euro_amount_payment_reference_and_metadata(): void
    {
        config(['services.stripe.success_url' => 'https://example.com/success', 'services.stripe.cancel_url' => 'https://example.com/cancel']);
        $pago = new Pago(['uuid' => 'pago-uuid', 'referencia' => 'Reserva']);
        $metadata = ['reserva_id' => '123'];
        $sessions = Mockery::mock(SessionService::class);
        $sessions->shouldReceive('create')->once()->with(Mockery::on(function ($params) use ($metadata) {
            $this->assertSame('payment', $params['mode']);
            $this->assertSame('pago-uuid', $params['client_reference_id']);
            $this->assertSame(1999, $params['line_items'][0]['price_data']['unit_amount']);
            $this->assertSame('eur', $params['line_items'][0]['price_data']['currency']);
            $this->assertSame('Reserva', $params['line_items'][0]['price_data']['product_data']['name']);
            $this->assertSame($metadata, $params['metadata']);
            $this->assertSame($metadata, $params['payment_intent_data']['metadata']);
            $this->assertSame('https://example.com/success', $params['success_url']);
            $this->assertSame('https://example.com/cancel', $params['cancel_url']);

            return true;
        }))->andReturn(Session::constructFrom(['url' => 'https://checkout.stripe.com/test']));

        $client = Mockery::mock(StripeClient::class);
        $client->shouldReceive('getService')->with('checkout')->andReturn((object) ['sessions' => $sessions]);

        $this->assertSame('https://checkout.stripe.com/test', (new StripeService($client))->crearCheckout($pago, 19.99, $metadata));
    }

    public function test_rejects_invalid_amount_without_calling_stripe(): void
    {
        $client = Mockery::mock(StripeClient::class);
        $client->shouldNotReceive('getService');
        $this->expectException(InvalidArgumentException::class);

        (new StripeService($client))->crearCheckout(new Pago, 0);
    }

    public function test_service_can_be_resolved_with_the_configured_stripe_secret(): void
    {
        config(['cashier.secret' => 'sk_test_example']);
        $this->assertInstanceOf(StripeService::class, app(StripeService::class));
        $this->assertSame('sk_test_example', app(StripeClient::class)->getApiKey());
    }
}
