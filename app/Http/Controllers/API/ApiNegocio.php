<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Negocio\Negocio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ApiNegocio extends Controller
{

    public function store(Request $request)
    {
        $val = $request->validate([
            'nombre' => ['required', 'string'],
            'direccion' => ['required', 'string'],
            'icono' => ['nullable', 'file', 'mimes:png,jpeg,jpg', 'max:5500'],
            'banner' => ['nullable', 'file', 'mimes:png,jpeg,jpg', 'max:5500'],
        ]);

        $val['slug'] = Str::slug($val['nombre']);
        $val['usuario_id'] = Auth::user()->id;

        Negocio::create($val);
        
        return response()->json([
            'msg' => 'Creado'
        ]);
    }

    public function update(Negocio $negocio, Request $request)
    {
        $val = $request->validate([
            'nombre' => ['sometimes', 'string'],
            'direccion' => ['sometimes', 'string'],
            'icono' => ['sometimes', 'file', 'mimes:png,jpeg,jpg', 'max:5500'],
            'banner' => ['sometimes', 'file', 'mimes:png,jpeg,jpg', 'max:5500'],
        ]);

        $negocio->update($val);

        return response()->json([
            'msg' => 'Actualizado'
        ]);
    }

    public function destroy(Negocio $negocio)
    {
        $negocio->delete();

        return response()->json([
            'msg' => 'Eliminado'
        ]);
    }
}
