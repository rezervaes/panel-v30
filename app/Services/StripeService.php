<?php

namespace App\Services;

use App\Models\Pagos\Pago;
use InvalidArgumentException;
use Stripe\StripeClient;

class StripeService
{
    public function __construct(private readonly StripeClient $stripe) {}

    /** El monto se recibe en euros; los metadatos deben ser pares clave/valor de Stripe. */
    public function crearCheckout(Pago $pago, float $monto, array $metadata = [], array $redirects = []): string
    {
        if (!is_finite($monto) || $monto <= 0 || round($monto * 100) < 1) {
            throw new InvalidArgumentException('El monto debe ser mayor que cero.');
        }

        $checkout = $this->stripe->checkout->sessions->create([
            'mode' => 'payment',
            'client_reference_id' => $pago->uuid,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'eur',
                    'unit_amount' => (int) round($monto * 100),
                    'product_data' => [
                        'name' => $pago->referencia ?: 'Pago',
                    ],
                ],
                'quantity' => 1,
            ]],
            'metadata' => $metadata,
            'payment_intent_data' => ['metadata' => $metadata],
            'success_url' => $redirects['success'] ?: url('/?checkout=success&session_id={CHECKOUT_SESSION_ID}'),
            'cancel_url' => $redirects['cancel'] ?: url('/?checkout=cancel'),
        ]);

        return $checkout->url;
    }
}
