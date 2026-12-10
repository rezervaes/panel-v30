<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Inscripciones\Inscripcion;
use App\Models\Inscripciones\InscripcionProducto;
use App\Models\Inscripciones\ReservaInscripcion;
use App\Models\Negocio\Empleado;
use App\Models\Negocio\Negocio;
use Illuminate\Http\Request;

class ApiReservaInscripcion extends Controller
{
    public function store(Request $request)
    {
        $val = $request->validate([
            'producto_id' => ['nullable', 'exists:inscripciones_productos,uuid'],
            'cliente.nombre' => ['required', 'string'],
            'cliente.apellido' => ['required', 'string'],
            'cliente.email' => ['required', 'string'],
            'estado' => ['nullable', 'in:pendiente,confirmado,cancelado'],
        ]);

        $val['inscripcion'] = Inscripcion::whereUuid($request->inscripcion)->first();
        $val['negocio_id'] = Negocio::whereUuid($val['inscripcion']->negocio->uuid)->first()->id;
        $val['producto'] = InscripcionProducto::whereUuid($val['producto_id'])->first();
        $val['cliente'] = $val['cliente'];
        $val['checkout'] = [];

        ReservaInscripcion::create($val);

        return response()->json([
            'msg' => 'Creado'
        ]);
    }

    public function update(ReservaInscripcion $inscripcion, Request $request)
    {
        $val = $request->validate([
            'estado' => ['sometimes', 'in:pendiente,confirmado,cancelado'],
        ]);

        $inscripcion->update($val);

        return response()->json([
            'msg' => 'Actualizadp'
        ]);
    }
}
