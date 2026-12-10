<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Inscripciones\ReservaInscripcion;
use App\Models\Suscripciones\Suscripcion;
use Illuminate\Http\Request;

class ApiReservaSuscripcion extends Controller
{
    public function store(Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['required', 'exists:negocios,uuid'],
            'cliente' => ['required', 'array'],
            'suscripcion_id' => ['required', 'uuid', 'exists:reservas_suscripciones,uuid'],
            'estado' => ['nullable', 'boolean'],
        ]);

        $val['suscripcion'] = Suscripcion::whereUuid($val['suscripcion_id'])->first();
        $val['checkout'] = [];

        ReservaInscripcion::create($val);

        return response()->json([
            'msg' => 'Creado'
        ]);
    }

    public function update(ReservaInscripcion $reservaSuscripcion, Request $request)
    {
        $val = $request->validate([
            'estado' => ['sometimes', 'boolean'],
        ]);

        $reservaSuscripcion->update($val);

        return response()->json([
            'msg' => 'Actualizado'
        ]);
    }
}
