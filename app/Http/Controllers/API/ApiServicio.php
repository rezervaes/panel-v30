<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Negocio\Negocio;
use App\Models\Negocio\Servicio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiServicio extends Controller
{
    public function store(Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['required', 'uuid', 'exists:negocios,uuid'],
            'nombre' => ['required', 'string'],
            'descripcion' => ['nullable', 'string'],
            'detalles' => ['nullable', 'string'],
            'bloqueo_diario' => ['nullable', 'boolean'],
            'precio_base' => ['required'],
            'icono' => ['nullable', 'file', 'mimes:png,jpeg,jpg', 'max:5500'],
        ]);

        $val['negocio_id'] = Negocio::whereUuid($val['negocio_id'])->first()->id;
        Servicio::create($val);

        return response()->json([
            'msg' => 'Creado'
        ]);
    }

    public function update(Servicio $servicio, Request $request)
    {
        $val = $request->validate([
            'nombre' => ['sometimes', 'string'],
            'descripcion' => ['sometimes', 'string'],
            'detalles' => ['sometimes', 'string'],
            'bloqueo_diario' => ['sometimes', 'boolean'],
            'visible' => ['sometimes', 'boolean'],
            'precio_base' => ['sometimes'],
            'icono' => ['sometimes', 'file', 'mimes:png,jpeg,jpg', 'max:5500'],
        ]);

        $servicio->update($val);

        return response()->json([
            'msg' => 'Actualizado'
        ]);
    }

    public function destroy(Servicio $servicio)
    {
        $servicio->delete();

        return response()->json([
            'msg' => 'Eliminado'
        ]);
    }
}
