<?php

namespace App\Http\Controllers\API\Servicio;

use App\Http\Controllers\Controller;
use App\Models\Negocios\Negocio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiServicio extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json($request->user()->negocios()->with('horarios')->latest('id')->paginate(20));
    }

    public function store(Request $request, Negocio $negocio): JsonResponse
    {
        abort_unless($negocio->usuario_id == $request->user()->id, 404);

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'between:1,99999', 'decimal:0,2'],
            'duracion' => ['required', 'integer', 'between:1,2147483647'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'icono' => ['nullable', 'image', 'mimes:jpg,png,jpeg', 'max:6000'],
            'banner' => ['nullable', 'image', 'mimes:jpg,png,jpeg', 'max:6000'],
        ]);

        $datos['descripcion'] ??= '';
        foreach (['icono', 'banner'] as $campo) {
            if ($request->hasFile($campo)) {
                $datos[$campo] = $request->file($campo)->store("servicios/{$negocio->uuid}", 'public');
            }
        }

        $servicio = $negocio->servicios()->create($datos);

        return response()->json(['msg' => 'Servicio creado correctamente', 'data' => $servicio], 201);
    }
}
