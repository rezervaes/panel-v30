<?php

namespace Tests\Feature;

use App\Services\StripeWebhookService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Stripe\Checkout\Session;
use Stripe\Collection;
use Stripe\PaymentIntent;
use Stripe\Service\Checkout\SessionService;
use Stripe\Service\PaymentIntentService;
use Stripe\StripeClient;
use Tests\TestCase;

class StripeWebhookTest extends TestCase
{
    public function test_signed_webhook_marks_only_the_referenced_payment_and_handles_replays(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->string('estado');
            $table->json('cliente')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        $refer = '6bf4efc6-3876-4b4d-9bb9-e980b387944e';
        $intents = Mockery::mock(PaymentIntentService::class);
        $intents->shouldReceive('retrieve')->twice()->with('pi_test', ['expand' => ['latest_charge.balance_transaction']])
            ->andReturn(PaymentIntent::constructFrom([
                'id' => 'pi_test', 'object' => 'payment_intent',
                'latest_charge' => ['id' => 'ch_test', 'object' => 'charge', 'balance_transaction' => null],
            ]), PaymentIntent::constructFrom([
                'id' => 'pi_test', 'object' => 'payment_intent',
                'latest_charge' => [
                    'id' => 'ch_test', 'object' => 'charge',
                    'balance_transaction' => [
                        'id' => 'txn_test', 'object' => 'balance_transaction',
                        'amount' => 2550, 'fee' => 63, 'net' => 2487, 'currency' => 'eur',
                    ],
                ],
            ]));
        $stripe = Mockery::mock(StripeClient::class);
        $stripe->shouldReceive('getService')->with('paymentIntents')->andReturn($intents);
        $sessions = Mockery::mock(SessionService::class);
        $sessions->shouldReceive('all')->once()->with(['payment_intent' => 'pi_test', 'limit' => 1])->andReturn(Collection::constructFrom([
            'object' => 'list',
            'data' => [[
                'id' => 'cs_test', 'object' => 'checkout.session', 'payment_status' => 'paid',
                'payment_intent' => 'pi_test', 'currency' => 'eur',
                'metadata' => ['webhook' => 'wh_pago', 'refer' => $refer],
            ]],
        ]));
        $stripe->shouldReceive('getService')->with('checkout')->andReturn((object) ['sessions' => $sessions]);
        $this->app->instance(StripeClient::class, $stripe);
        try {
            DB::table('pagos')->insert([
                ['uuid' => $refer, 'estado' => 'pendiente'],
                ['uuid' => '428e09c2-053e-470a-a52a-acdf4007e445', 'estado' => 'pendiente'],
            ]);
            DB::table('pagos')->where('uuid', $refer)->update(['cliente' => json_encode(['nombre' => 'Ana', 'checkout' => ['dato_previo' => 'conservar']])]);

            $this->sendEvent('checkout.session.completed', 'unpaid', refer: $refer)->assertOk();
            $this->assertDatabaseHas('pagos', ['uuid' => $refer, 'estado' => 'pendiente']);

            $this->sendEvent('checkout.session.completed', refer: $refer, webhook: 'wh_otro')->assertOk();
            $this->assertDatabaseHas('pagos', ['uuid' => $refer, 'estado' => 'pendiente']);

            $this->sendEvent('checkout.session.completed', refer: $refer)->assertOk();
            $this->assertDatabaseHas('pagos', ['uuid' => $refer, 'estado' => 'pagado']);
            $clientePendiente = json_decode(DB::table('pagos')->where('uuid', $refer)->value('cliente'), true);
            $this->assertNull($clientePendiente['checkout']['neto']);

            $this->sendEvent('charge.updated', object: [
                'id' => 'ch_test', 'object' => 'charge', 'paid' => true, 'refunded' => false,
                'payment_intent' => 'pi_test', 'balance_transaction' => 'txn_test',
            ])->assertOk();
            $this->assertDatabaseHas('pagos', ['uuid' => $refer, 'estado' => 'pagado']);
            $cliente = json_decode(DB::table('pagos')->where('uuid', $refer)->value('cliente'), true);
            $this->assertSame('Ana', $cliente['nombre']);
            $this->assertSame('conservar', $cliente['checkout']['dato_previo']);
            $this->assertSame('cs_test', $cliente['checkout']['id']);
            $this->assertSame(24.87, $cliente['checkout']['neto']);
            $this->assertSame(0.63, $cliente['checkout']['comision']);
            $this->assertSame('txn_test', $cliente['checkout']['balance_transaction']['id']);
            $updatedAt = DB::table('pagos')->where('uuid', $refer)->value('updated_at');

            $this->travel(5)->seconds();
            $this->sendEvent('checkout.session.completed', refer: $refer)->assertOk();
            $this->assertSame($updatedAt, DB::table('pagos')->where('uuid', $refer)->value('updated_at'));
            $this->assertDatabaseHas('pagos', ['uuid' => '428e09c2-053e-470a-a52a-acdf4007e445', 'estado' => 'pendiente']);

            DB::table('pagos')->where('uuid', $refer)->update(['estado' => 'reembolsado']);
            $this->sendEvent('checkout.session.completed', refer: $refer)->assertOk();
            $this->assertDatabaseHas('pagos', ['uuid' => $refer, 'estado' => 'reembolsado']);
            $this->sendEvent('checkout.session.completed', refer: 'invalid')->assertStatus(422);
            $this->sendEvent('checkout.session.completed', refer: '28fcf7d4-230a-4257-8325-ac525bad6cdf')->assertNotFound();
        } finally {
            $this->travelBack();
            Schema::dropIfExists('pagos');
        }
    }

    public function test_paid_checkout_dispatches_verified_metadata(): void
    {
        $handler = Mockery::mock(StripeWebhookService::class);
        $handler->shouldReceive('procesar')->once()->with(Mockery::on(fn (Session $session) => $session->metadata->webhook === 'wh_pago' && $session->metadata->refer === 'payment-uuid'
        ));
        $this->app->instance(StripeWebhookService::class, $handler);

        $this->sendEvent('checkout.session.completed')->assertOk()->assertJson(['received' => true]);
    }

    public function test_async_success_also_dispatches(): void
    {
        $handler = Mockery::mock(StripeWebhookService::class);
        $handler->shouldReceive('procesar')->once();
        $this->app->instance(StripeWebhookService::class, $handler);

        $this->sendEvent('checkout.session.async_payment_succeeded')->assertOk();
    }

    public function test_unpaid_and_irrelevant_events_are_ignored(): void
    {
        $handler = Mockery::mock(StripeWebhookService::class);
        $handler->shouldNotReceive('procesar');
        $this->app->instance(StripeWebhookService::class, $handler);

        $this->sendEvent('checkout.session.completed', 'unpaid')->assertOk();
        $this->sendEvent('checkout.session.expired')->assertOk();
    }

    public function test_invalid_signature_is_rejected(): void
    {
        $handler = Mockery::mock(StripeWebhookService::class);
        $handler->shouldNotReceive('procesar');
        $this->app->instance(StripeWebhookService::class, $handler);

        $this->sendEvent('checkout.session.completed', signature: 'invalid')->assertStatus(400);
    }

    public function test_missing_secret_does_not_accept_events(): void
    {
        $this->app->instance(StripeWebhookService::class, Mockery::mock(StripeWebhookService::class));
        config(['cashier.webhook.secret' => null]);

        $this->postJson('/api/stripe/webhook', [])->assertStatus(503);
    }

    private function sendEvent(string $type, string $status = 'paid', ?string $signature = null, string $refer = 'payment-uuid', string $webhook = 'wh_pago', ?array $object = null)
    {
        config(['cashier.webhook.secret' => 'whsec_test']);
        $payload = json_encode([
            'id' => 'evt_test',
            'object' => 'event',
            'type' => $type,
            'data' => ['object' => $object ?? [
                'id' => 'cs_test',
                'object' => 'checkout.session',
                'payment_status' => $status,
                'payment_intent' => 'pi_test',
                'currency' => 'eur',
                'metadata' => ['webhook' => $webhook, 'refer' => $refer],
            ]],
        ]);
        $timestamp = time();
        $signature ??= 't='.$timestamp.',v1='.hash_hmac('sha256', $timestamp.'.'.$payload, 'whsec_test');

        return $this->call('POST', '/api/stripe/webhook', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_STRIPE_SIGNATURE' => $signature,
        ], $payload);
    }
}
