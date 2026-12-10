<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Negocio\Negocio;
use App\Models\Pagos\Pago;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ApiPago extends Controller
{
    public function store(Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['required', 'uuid', 'exists:negocios,uuid'],
            'cliente' => ['required', 'array'],
            'cliente.nombre' => ['required', 'string'],
            'cliente.apellido' => ['required', 'string'],
            'cliente.email' => ['required', 'email'],
            'referencia' => ['required', 'string'],
            'monto' => ['nullable', 'string'],
        ]);

        $val['negocio_id'] = Negocio::whereUuid($val['negocio_id'])->first()->id;
        $pago = Pago::create($val);

        try {
            $url = app(StripeService::class)->crearCheckout($pago, $val['monto'], [
                'webhook' => 'wh_pago',
                'refer' => $pago->uuid,
            ],
            [
                'success' => config('redirects.pago').$pago->uuid,
                'cancel' => config('redirects.pago').$pago->uuid 
            ]);
        } catch (\Throwable $th) {
            Log::info($th);

            return response()->json([
                'msg' => 'No se ha podido completar el proceso de pago. Inténtalo más tarde'
            ], 500);
        }

        return response()->json([
            'msg' => 'Creado',
            'url' => $url
        ]);
    }

    public function update(Pago $pago, Request $request)
    {
        $val = $request->validate([
            'referencia' => ['sometimes', 'string'],
        ]);

        $pago->update($val);

        return response()->json([
            'msg' => 'Actualizado'
        ]);
    }
}
