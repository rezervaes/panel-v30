<?php

namespace App\Services;

use App\Models\Pagos\Pago;
use App\Models\Pagos\PagoRegistro;
use App\Models\Reserva\ReservaEvento;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Stripe\BalanceTransaction;
use Stripe\Charge;
use Stripe\Checkout\Session;
use Stripe\StripeClient;

class StripeWebhookService
{
    public function procesar(Session $session, ?BalanceTransaction $balance = null): void
    {
        $webhook = $session->metadata->webhook ?? null;
        $refer = $session->metadata->refer ?? null;

        if ($session->payment_status !== 'paid') {
            return;
        }

        if (in_array($webhook, ['wh_enlace', 'wh_reserva_evento'], true)) {
            $this->registrarPago($session, $balance);
            return;
        }

        if ($webhook !== 'wh_pago') {
            Log::notice('Webhook de Checkout no reconocido.', ['webhook' => $webhook, 'session' => $session->id]);
            return;
        }

        if (! is_string($refer) || ! Str::isUuid($refer)) {
            throw ValidationException::withMessages(['refer' => 'Debe contener la UUID del pago.']);
        }

        $this->wh_pago($refer, $session);
    }

    public function wh_pago(string $refer, Session $session): void
    {
       Log::info('OK');
       return;
    }

    private function registrarPago(Session $session, ?BalanceTransaction $balance): void
    {
        if ($balance === null) {
            $intent = $session->payment_intent;
            $intent = app(StripeClient::class)->paymentIntents->retrieve(
                is_string($intent) ? $intent : $intent->id,
                ['expand' => ['latest_charge.balance_transaction']]
            );
            $balance = $intent->latest_charge->balance_transaction ?? null;
        }

        DB::transaction(function () use ($session, $balance) {
            $meta = $session->metadata;
            $pago = Pago::whereUuid($meta->refer)->lockForUpdate()->firstOrFail();

            if (PagoRegistro::where('pago_id', $pago->id)->where('checkout->id', $session->id)->exists()) {
                return;
            }

            if ($pago->estado !== 'pagado') {
                $pago->update(['estado' => 'pagado']);
                if ($meta->webhook === 'wh_reserva_evento') {
                    ReservaEvento::whereUuid($meta->reserva)->update(['estado' => true]);
                }
            }

            // Stripe puede publicar el saldo más tarde mediante charge.updated.
            if ($balance === null) {
                return;
            }

            if ($balance->currency !== 'eur' || ! is_int($balance->net)) {
                throw new \UnexpectedValueException('Se esperaba un saldo de Stripe en céntimos de euro.');
            }

            $netoStripe = $balance->net;
            // Comisión del 2 % sobre el neto positivo, redondeada al céntimo.
            $comision = intdiv(max(0, $netoStripe) * 2 + 50, 100);

            PagoRegistro::create([
                'pago_id' => $pago->id,
                'referencia' => 'Entrada vendida',
                'checkout' => $session->toArray(),
                'neto' => number_format(($netoStripe - $comision) / 100, 2, '.', ''),
            ]);
        });
    }

    public function procesarCargo(Charge $charge): void
    {
        if (! $charge->paid || $charge->refunded || ! $charge->balance_transaction || ! $charge->payment_intent) {
            return;
        }

        $intentId = is_string($charge->payment_intent) ? $charge->payment_intent : $charge->payment_intent->id;
        $sessions = app(StripeClient::class)->checkout->sessions->all([
            'payment_intent' => $intentId,
            'limit' => 1,
        ]);

        foreach ($sessions->data as $session) {
            if ($session->payment_status === 'paid') {
                $balance = $charge->balance_transaction;
                if (is_string($balance)) {
                    $balance = app(StripeClient::class)->balanceTransactions->retrieve($balance);
                }
                $this->procesar($session, $balance);
            }
        }
    }
}
