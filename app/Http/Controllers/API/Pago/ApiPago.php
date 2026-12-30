<?php

namespace App\Http\Controllers\API\Pago;

use App\Http\Controllers\Controller;
use App\Models\Negocios\Negocio;
use App\Models\Pagos\Pago;
use App\Services\StripeService;
use Illuminate\Http\Request;

class ApiPago extends Controller
{

    // Show
    public function show(Pago $pago)
    {
        abort_if(!$pago, 'No se ha encontrado el pago.', 404);

        // Prepara la vista
        $vista = view('panel.modulos.pagos.info.info', compact('pago'))->render();

        // Response
        return response()->json([
            'pago' => $vista
        ]);
    }

    // Store
    public function store(Request $request, StripeService $stripe)
    {
        // Validacion
        $val = $request->validate([
            'cliente' => ['array', 'required'],
            'cliente.nombre' => ['string', 'required'],
            'cliente.apellido' => ['string', 'required'],
            'cliente.email' => ['email', 'required'],
            #
            'negocio' => ['uuid', 'exists:negocios,uuid'],
            'referencia' => ['string', 'required'],
            'monto' => ['numeric', 'decimal:0,2', 'min:10', 'max:10000', 'required'],
        ]);

        // Fetch y seteadores
        $negocio = Negocio::whereUuid($val['negocio'])->first();
        $monto = $val['monto'];

        // Crea registro de pago
        $pago = Pago::create([
            'checkout' => ['sin checkout creado'],
            'cliente' => $val['cliente'],
            'estado' => 'pendiente',
            'monto' => $val['monto'],
            'negocio_id' => $negocio->id,
            'referencia' => $val['referencia']
        ]);

        $cliente = $val['cliente'];

        // Mayusculas primero para clientes
        foreach (['nombre', 'apellido'] as $campo) {
            $cliente[$campo] = mb_convert_case($cliente[$campo], MB_CASE_TITLE, 'UTF-8');
        }

        // Preparación con Stripe
        $checkout = $stripe->crearCheckout($pago, $monto, [
            'refer' => $pago->uuid,
            'webhook' => 'wh_enlace'
        ],
        [
            'success' => 'https://google.com',
            'cancel' => 'https://youtube.com',
        ]);

        // Actualiza el campo de checkout del pago
        $pago->update([
            'checkout' => $checkout
        ]);

        // Respuesta final
        return response()->json([
            'msg' => 'Enlace creado con éxito',
            'url' => $checkout['url'],
            'checkout' => $checkout,
        ]);
    }

    // Store
    public function update(Pago $pago, Request $request)
    {
        abort_unless($request->user()->negocios()->whereKey($pago->negocio_id)->exists(), 404);

        $val = $request->validate([
            'cliente' => ['required', 'array'],
            'cliente.nombre' => ['required', 'string'],
            'cliente.apellido' => ['required', 'string'],
            'referencia' => ['required', 'string'],
        ]);

        $cliente = $val['cliente'];

        // Mayusculas primero para clientes
        foreach (['nombre', 'apellido'] as $campo) {
            $cliente[$campo] = mb_convert_case($cliente[$campo], MB_CASE_TITLE, 'UTF-8');
        }

        $pago->update([
            'referencia' => $val['referencia'],
            'cliente' => array_replace($pago->cliente, [
                'nombre' => $val['cliente']['nombre'],
                'apellido' => $val['cliente']['apellido'],
            ]),
        ]);

        // Respuesta final
        return response()->json([
            'msg' => 'Actualizado',
        ]);
    }
}
