<?php

namespace App\Http\Controllers\API\Servicio;

use App\Http\Controllers\Controller;
use App\Models\Negocios\Negocio;
use App\Models\Servicios\Servicio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiServicio extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json($request->user()->negocios()->with('horarios')->latest('id')->paginate(20));
    }

    public function show(Servicio $servicio, Request $request)
    {
        abort_unless($servicio->negocio?->usuario_id == $request->user()->id, 404, 'Servicio no encontrado.');

        return response()->json([
            'vista' => view('panel.single.negocio.info.info_servicio', compact('servicio'))->render()
        ]);
    }

    public function store(Request $request, Negocio $negocio)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'precio' => ['required', 'numeric', 'between:1,99999', 'decimal:0,2'],
            'duracion' => ['required', 'integer', 'between:1,2147483647'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'icono' => ['nullable', 'image', 'mimes:jpg,png,jpeg', 'max:6000'],
            'banner' => ['nullable', 'image', 'mimes:jpg,png,jpeg', 'max:6000'],
        ]);

        foreach (['icono', 'banner'] as $campo) {
            if ($request->hasFile($campo)) {
                $datos[$campo] = $request->file($campo)->store("servicio/icon/", 'public');
            }
        }

        $datos['negocio_id'] = $negocio->id;
        $datos['descripcion'] = $datos['descripcion'] ?? '';
        
        Servicio::create($datos);

        return response()->json(['msg' => 'Servicio actualizado correctamente'], 201);
    }

    public function update(Request $request, Servicio $servicio): JsonResponse
    {
        abort_unless($servicio->negocio?->usuario_id == $request->user()->id, 404, 'Servicio no encontrado.');

        $datos = $request->validate([
            'nombre' => ['sometimes', 'string', 'max:255'],
            'precio' => ['sometimes', 'numeric', 'between:1,99999', 'decimal:0,2'],
            'duracion' => ['sometimes', 'integer', 'between:1,2147483647'],
            'descripcion' => ['sometimes', 'string', 'max:255'],
            'icono' => ['sometimes', 'image', 'mimes:jpg,png,jpeg', 'max:6000'],
            'banner' => ['sometimes', 'image', 'mimes:jpg,png,jpeg', 'max:6000'],
        ]);

        foreach (['icono', 'banner'] as $campo) {
            if ($request->hasFile($campo)) {
                $datos[$campo] = $request->file($campo)->store("servicios/{$servicio->negocio->uuid}", 'public');
            }
        }

        $servicio->update($datos);

        return response()->json(['msg' => 'Servicio actualizado correctamente'], 201);
    }
}
