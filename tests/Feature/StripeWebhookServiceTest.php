<?php

namespace Tests\Feature;

use App\Models\Pagos\Pago;
use App\Models\Pagos\PagoRegistro;
use App\Services\StripeWebhookService;
use Illuminate\Support\Facades\DB;
use Stripe\BalanceTransaction;
use Stripe\Charge;
use Stripe\Checkout\Session;
use Stripe\StripeClient;
use Tests\TestCase;

class StripeWebhookServiceTest extends TestCase
{
    public function test_descuenta_comision_una_vez_al_recibir_el_neto_de_stripe(): void
    {
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        DB::statement('PRAGMA foreign_keys = OFF');
        (require database_path('migrations/2026_12_30_100817_create_pagos_table.php'))->up();

        $pago = Pago::create([
            'negocio_id' => 1, 'checkout' => ['id' => 'cs_test'], 'cliente' => [],
            'referencia' => 'Prueba', 'monto' => 100, 'estado' => 'pendiente',
        ]);
        $session = Session::constructFrom([
            'id' => 'cs_test', 'payment_status' => 'paid', 'payment_intent' => 'pi_test',
            'metadata' => ['refer' => $pago->uuid, 'webhook' => 'wh_enlace'],
        ]);
        $intents = \Mockery::mock();
        $intents->shouldReceive('retrieve')->once()->with('pi_test', [
            'expand' => ['latest_charge.balance_transaction'],
        ])->andReturn((object) ['latest_charge' => (object) ['balance_transaction' => null]]);
        $sessions = \Mockery::mock();
        $sessions->shouldReceive('all')->twice()->andReturn((object) ['data' => [$session]]);
        $balances = \Mockery::mock();
        $balances->shouldReceive('retrieve')->with('txn_test')->twice()->andReturn(
            BalanceTransaction::constructFrom(['currency' => 'eur', 'net' => 9725])
        );
        $this->app->instance(StripeClient::class, (object) [
            'paymentIntents' => $intents,
            'checkout' => (object) ['sessions' => $sessions],
            'balanceTransactions' => $balances,
        ]);

        $service = new StripeWebhookService();
        $service->procesar($session);
        $this->assertSame('pagado', $pago->refresh()->estado);
        $this->assertSame(0, PagoRegistro::count());

        $charge = Charge::constructFrom([
            'paid' => true, 'refunded' => false, 'payment_intent' => 'pi_test',
            'balance_transaction' => 'txn_test',
        ]);
        $service->procesarCargo($charge);
        $service->procesarCargo($charge);

        // 97,25 EUR menos 1,945 EUR redondeados a 1,95 EUR.
        $this->assertEquals(95.30, PagoRegistro::sole()->neto);
        $this->assertEquals(100, $pago->refresh()->monto);
    }
}
