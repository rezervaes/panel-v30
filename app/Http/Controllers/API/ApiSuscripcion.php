<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Negocio\Negocio;
use App\Models\Suscripciones\Suscripcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiSuscripcion extends Controller
{

    public function store(Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['required', 'exists:negocios,uuid'],
            'nombre' => ['required', 'string'],
            'descripcion' => ['required', 'string'],
            'icono' => ['nullable', 'file', 'mimes:png,jpeg,jpg', 'max:5500'],
            'banner' => ['nullable', 'file', 'mimes:png,jpeg,jpg', 'max:5500'],
            'precio' => ['required'],
            'modalidad' => ['required', 'in:semanal,mensual,trimestral,semestral,anual'],
            'visible' => ['nullable', 'boolean'],
        ]);

        $val['negocio_id'] = Negocio::whereUuid($val['negocio_id'])->first()->id;

        Suscripcion::create($val);
        
        return response()->json([
            'msg' => 'Creado'
        ]);
    }

    public function update(Suscripcion $suscripcion, Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['sometimes', 'exists:negocios,uuid'],
            'nombre' => ['sometimes', 'string'],
            'descripcion' => ['sometimes', 'string'],
            'icono' => ['nullable', 'file', 'mimes:png,jpeg,jpg', 'max:5500'],
            'banner' => ['nullable', 'file', 'mimes:png,jpeg,jpg', 'max:5500'],
            'precio' => ['required'],
            'modalidad' => ['sometimes', 'in:semanal,mensual,trimestral,semestral,anual'],
            'visible' => ['nullable', 'boolean'],
        ]);

        $suscripcion->update($val);

        return response()->json([
            'msg' => 'Actualizado'
        ]);
    }

    public function destroy(Suscripcion $suscripcion)
    {
        $suscripcion->delete();

        return response()->json([
            'msg' => 'Eliminado'
        ]);
    }
}
