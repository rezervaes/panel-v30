<?php

namespace App\Http\Controllers\API\Webhook;

use App\Http\Controllers\Controller;
use App\Services\StripeWebhookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use UnexpectedValueException;

class ApiWebhookStripe extends Controller
{
    public function __invoke(Request $request, StripeWebhookService $handler): JsonResponse
    {
        $secret = config('cashier.webhook.secret');
        abort_unless(is_string($secret) && $secret !== '', 503, 'Webhook de Stripe sin configurar.');

        try {
            $event = Webhook::constructEvent(
                $request->getContent(),
                $request->header('Stripe-Signature', ''),
                $secret,
            );
        } catch (SignatureVerificationException | UnexpectedValueException $exception) {
            return response()->json(['message' => 'Firma o contenido de Stripe inválido.'], 400);
        }

        if (in_array($event->type, ['checkout.session.completed', 'checkout.session.async_payment_succeeded'], true)) {
            $session = $event->data->object;

            if ($session->payment_status === 'paid') {
                $handler->procesar($session);
            }
        }

        if ($event->type === 'charge.updated') {
            $handler->procesarCargo($event->data->object);
        }

        return response()->json(['received' => true]);
    }
}
