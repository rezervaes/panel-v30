<?php

namespace App\Services;

use App\Models\Pagos\Pago;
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
    public function procesar(Session $session): void
    {
        $webhook = $session->metadata->webhook ?? null;
        $refer = $session->metadata->refer ?? null;

        // Lista explícita: los metadatos no pueden ejecutar métodos arbitrarios.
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
        DB::transaction(function () use ($refer, $session) {
            $pago = Pago::whereUuid($refer)->lockForUpdate()->firstOrFail();

            $checkout = $pago->cliente['checkout'] ?? [];
            if ($pago->estado === 'pagado' && (isset($checkout['neto']) || (($checkout['id'] ?? $session->id) !== $session->id))) {
                return;
            }

            if (in_array($pago->estado, ['pendiente', 'fallido', 'pagado'], true)) {
                $intentId = is_string($session->payment_intent) ? $session->payment_intent : $session->payment_intent?->id;
                $intent = $intentId ? app(StripeClient::class)->paymentIntents->retrieve($intentId, [
                    'expand' => ['latest_charge.balance_transaction'],
                ]) : null;
                $balance = $intent?->latest_charge instanceof Charge ? $intent->latest_charge->balance_transaction : null;

                $neto = null;

                if ($balance instanceof BalanceTransaction) {
                    $netoStripe = $balance->net / 100;

                    $comFija = (float) config('contabi.api.com_fijo', 0);
                    $comPorcentual = round(
                        $netoStripe * (float) config('contabi.api.com_porcentaje', 0), 2
                    );

                    $neto = round($netoStripe - $comFija - $comPorcentual, 2);
                }

                $cliente = $pago->cliente ?? [];
                $cliente['checkout'] = array_replace($checkout, $session->toArray(), [
                    'neto' => $neto,
                    'comision' => $balance instanceof BalanceTransaction ? $balance->fee / 100 : null,
                    'bruto' => $balance instanceof BalanceTransaction ? $balance->amount / 100 : null,
                    'moneda' => $balance instanceof BalanceTransaction ? $balance->currency : $session->currency,
                    'balance_transaction' => $balance instanceof BalanceTransaction ? $balance->toArray() : null,
                ]);

                $pago->update(['estado' => 'pagado', 'cliente' => $cliente]);
            }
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
                $this->procesar($session);
            }
        }
    }
}
