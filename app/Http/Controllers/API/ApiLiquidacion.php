<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Pagos\Liquidacion;
use Illuminate\Http\Request;

class ApiLiquidacion extends Controller
{
    public function store(Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['required', 'uuid', 'exists:negocios,uuid'],
            'cuenta_id' => ['required', 'uuid', 'exists:cuentas_cobro,uuid'],
            'lotes' => ['nullable', 'array'],
            'monto' => ['nullable', 'string'],
        ]);

        Liquidacion::create($val);

        return response()->json([
            'msg' => 'Creado'
        ]);
    }

    public function update(Liquidacion $liquidacion, Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['sometimes', 'uuid', 'exists:uuid'],
            'cliente' => ['sometimes', 'array'],
            'referencia' => ['sometimes', 'string'],
            'monto' => ['sometimes', 'string'],
        ]);

        $liquidacion->update($val);

        return response()->json([
            'msg' => 'Actualizado'
        ]);
    }
}
