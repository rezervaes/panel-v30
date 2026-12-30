<?php

namespace App\Services;

use App\Models\Pagos\Pago;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Stripe\Charge;
use Stripe\Checkout\Session;
use Stripe\StripeClient;

class StripeWebhookService
{
    public function procesar(Session $session): void
    {
        $webhook = $session->metadata->webhook ?? null;
        $refer = $session->metadata->refer ?? null;

        switch ($webhook) {
            case 'wh_enlace':
                $this->wh_enlace($refer);
            break;
            
            default:
                Log::info('DEFAULT ACT');
            break;
        }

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
       Log::info('OK');
    }

    public function wh_enlace(string $refer): void
    {
        // Localizar pago
        $pago = Pago::whereUuid($refer)->first();

        $pago->update([
            'estado' => 'pagado'
        ]);

        Log::info($pago);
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
