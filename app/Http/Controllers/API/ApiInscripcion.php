<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Inscripciones\Inscripcion;
use App\Models\Negocio\Negocio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiInscripcion extends Controller
{
    public function store(Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['required', 'exists:negocios,uuid'],
            'nombre' => ['required', 'string'],
            'descripcion' => ['nullable', 'string'],
            'icono' => ['nullable', 'file', 'mimes:jpg,jpeg,png'],
            'banner' => ['nullable', 'file', 'mimes:jpg,jpeg,png'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $val['usuario_id'] = Auth::user()->id;
        $val['negocio_id'] = Negocio::whereUuid($val['negocio_id'])->first()->id;

        Inscripcion::create($val);

        return response()->json([
            'msg' => 'Creado'
        ]);
    }

    public function update(Inscripcion $inscripcion, Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['sometimes', 'exists:negocios,uuid'],
            'nombre' => ['sometimes', 'string'],
            'descripcion' => ['sometimes', 'string'],
            'icono' => ['sometimes', 'file', 'mimes:jpg,jpeg,png'],
            'banner' => ['sometimes', 'file', 'mimes:jpg,jpeg,png'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $inscripcion->update($val);

        return response()->json([
            'msg' => 'Actualizado'
        ]);
    }

    public function destroy(Inscripcion $inscripcion)
    {
        $inscripcion->delete();

        return response()->json([
            'msg' => 'Eliminado'
        ]);
    }
}
