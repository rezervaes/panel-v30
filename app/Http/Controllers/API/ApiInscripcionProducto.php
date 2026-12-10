<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Inscripciones\Inscripcion;
use App\Models\Inscripciones\InscripcionProducto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiInscripcionProducto extends Controller
{
    public function store(Request $request)
    {
        $val = $request->validate([
            'inscripcion_id' => ['required', 'exists:inscripciones,uuid'],
            'nombre' => ['required', 'string'],
            'descripcion' => ['nullable', 'string'],
            'icono' => ['nullable', 'file', 'mimes:jpg,jpeg,png'],
            'precio' => ['required'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $val['inscripcion_id'] = Inscripcion::whereUuid($val['inscripcion_id'])->first()->id;

        InscripcionProducto::create($val);

        return response()->json([
            'msg' => 'Creado'
        ]);
    }

    public function update(InscripcionProducto $producto, Request $request)
    {
        $val = $request->validate([
            'inscripcion_id' => ['sometimes', 'exists:inscripciones,uuid'],
            'nombre' => ['sometimes', 'string'],
            'descripcion' => ['sometimes', 'string'],
            'icono' => ['sometimes', 'file', 'mimes:jpg,jpeg,png'],
            'precio' => ['sometimes'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        $producto->update($val);

        return response()->json([
            'msg' => 'Actualizado'
        ]);
    }

    public function destroy(InscripcionProducto $producto)
    {
        $producto->delete();

        return response()->json([
            'msg' => 'Eliminado'
        ]);
    }
}
