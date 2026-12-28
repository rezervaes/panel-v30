<?php

namespace App\Http\Controllers\API\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Negocios\NegocioKyc;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use stdClass;

class ApiWebhookDidit extends Controller
{
    public function didit(Request $request): JsonResponse
    {
        $event = $this->verificarDidit($request);
        if (filter_var($request->header('X-Didit-Test-Webhook'), FILTER_VALIDATE_BOOLEAN) || ($event->webhook_type ?? null) !== 'status.updated') {
            return response()->json(['received' => true]);
        }

        $estado = match ($event->status ?? null) {
            'Approved' => 'aprobado',
            'Declined', 'Expired', 'Kyc Expired', 'Abandoned' => 'rechazado',
            'In Review' => 'revision',
            'Not Started', 'In Progress', 'Awaiting User', 'Resubmitted' => 'pendiente',
            default => null,
        };

        if ($estado !== null && Str::isUuid($event->vendor_data ?? null) && Str::isUuid($event->session_id ?? null)) {
            DB::transaction(function () use ($event, $estado) {
                $kyc = NegocioKyc::where('uuid', $event->vendor_data)->lockForUpdate()->first();
                $meta = $kyc?->didit_compilance ?? [];
                if (($meta['session_id'] ?? null) !== $event->session_id) {
                    return;
                }

                // Didit renueva timestamp al reintentar. created_at identifica el momento del cambio.
                $fecha = $event->created_at ?? $event->timestamp;
                if (
                    ! is_int($fecha) || $fecha < ($meta['created_at'] ?? 0)
                    || (isset($event->event_id) && $event->event_id === ($meta['event_id'] ?? null))
                ) {
                    return;
                }

                $kyc->update([
                    'estado' => $estado,
                    'didit_compilance' => array_merge($meta, [
                        'status' => $event->status,
                        'event_id' => $event->event_id ?? null,
                        'created_at' => $fecha,
                    ]),
                ]);
            });
        }

        return response()->json(['received' => true]);
    }

    private function verificarDidit(Request $request): stdClass
    {
        $secret = config('services.didit.webhook_secret');
        abort_if(blank($secret), 503, 'Webhook de Didit sin configurar.');

        $ts = $request->header('X-Timestamp', '');
        abort_unless(ctype_digit($ts) && abs(time() - (int) $ts) <= config('services.didit.webhook_tolerance'), 401);

        $raw = $request->getContent();
        $event = json_decode($raw);
        abort_unless($event instanceof stdClass && is_int($event->timestamp ?? null) && $event->timestamp === (int) $ts, 400);

        $signature = $request->header('X-Signature-V2');
        if ($signature !== null) {
            $body = json_encode($this->ordenar($event), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        } else {
            $body = $raw;
            $signature = $request->header('X-Signature', '');
        }

        abort_unless(hash_equals(hash_hmac('sha256', $body, $secret), $signature), 401);

        return $event;
    }

    private function ordenar(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map($this->ordenar(...), $value);
        }
        if ($value instanceof stdClass) {
            $fields = get_object_vars($value);
            ksort($fields, SORT_STRING);

            return (object) array_map($this->ordenar(...), $fields);
        }

        return $value;
    }
}
