<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Negocio\Empleado;
use App\Models\Negocio\Negocio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ApiEmpleado extends Controller
{
    public function store(Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['required', 'uuid', 'exists:negocios,uuid'],
            'nombre' => ['required', 'string'],
            'apellido' => ['nullable', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'avatar' => ['nullable', 'file', 'mimes:png,jpeg,jpg', 'max:5500'],
            'activo' => ['nullable', 'boolean'],
            'rol' => ['required', 'in:empleado,gerente,administrador'],
        ]);

        $val['negocio_id'] = Negocio::whereUuid($val['negocio_id'])->first()->id;

        Empleado::create($val);

        return response()->json([
            'msg' => 'Creado'
        ]);
    }

    public function update(Empleado $empleado, Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['sometimes', 'uuid', 'exists:uuid'],
            'nombre' => ['sometimes', 'string'],
            'apellido' => ['sometimes', 'string'],
            'email' => ['sometimes', 'email'],
            'password' => ['sometimes', 'string'],
            'avatar' => ['sometimes', 'file', 'mimes:png,jpeg,jpg', 'max:5500'],
            'activo' => ['sometimes', 'boolean'],
            'rol' => ['sometimes', 'in:empleado,gerente,administrador'],
        ]);

        $empleado->update($val);

        return response()->json([
            'msg' => 'Actualizado'
        ]);
    }

    public function destroy(Empleado $empleado)
    {
        $empleado->delete();

        return response()->json([
            'msg' => 'Eliminado'
        ]);
    }
}
