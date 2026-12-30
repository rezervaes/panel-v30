<?php

namespace App\Http\Controllers\API\Evento;

use App\Http\Controllers\Controller;
use App\Models\Evento\Evento;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApiEvento extends Controller
{
    // SHOW
    public function show(Evento $evento, Request $request)
    {
        abort_if(!$evento, 404, 'No se ha encontrado el evento');

        if ($request['query'] == 'entradas') {
            $entradas = $evento->entradas;
            $vista = view('panel.single.evento.info.entradas', compact('entradas'))->render();

            return response()->json([
                'entradas' => $vista
            ]);
        }
    }

    public function store(Request $request): JsonResponse
    {
        $imagen = ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5000'];
        $datos = $request->validate([
            'negocio' => ['required', 'uuid'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string', 'max:255'],
            'lugar' => ['required', 'string', 'max:255'],
            'fecha' => ['required', 'date_format:Y-m-d'],
            'hora' => ['required', 'date_format:H:i'],
            'estado' => ['sometimes', 'boolean'],
            'icono' => $imagen,
            'banner' => $imagen,
        ]);

        $negocio = $request->user()->negocios()->whereUuid($datos['negocio'])->firstOrFail();
        $datos['fecha'] .= ' '.$datos['hora'].':00';
        $datos['estado'] = $request->boolean('estado');
        unset($datos['negocio'], $datos['hora']);

        $evento = DB::transaction(function () use ($negocio, $datos) {
            $datos = $this->guardarImagenes($datos, "eventos/{$negocio->uuid}");

            return $negocio->eventos()->create($datos);
        });

        return response()->json(['msg' => 'Evento creado correctamente', 'data' => $evento], 201);
    }

    public function update(Request $request, Evento $evento): JsonResponse
    {
        $negocio = $request->user()->negocios()->whereKey($evento->negocio_id)->firstOrFail();
        $imagen = ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5000'];

        $datos = $request->validate([
            'nombre' => ['sometimes', 'string', 'max:255'],
            'descripcion' => ['sometimes', 'string', 'max:255'],
            'lugar' => ['sometimes', 'string', 'max:255'],
            'fecha' => ['sometimes', 'date_format:Y-m-d'],
            'hora' => ['sometimes', 'date_format:H:i'],
            'estado' => ['sometimes', 'boolean'],
            'icono' => $imagen,
            'banner' => $imagen,
        ]);

        if (isset($datos['fecha']) || isset($datos['hora'])) {
            $actual = \Carbon\Carbon::parse($evento->fecha);
            $datos['fecha'] = ($datos['fecha'] ?? $actual->format('Y-m-d')).' '.($datos['hora'] ?? $actual->format('H:i')).':00';
            unset($datos['hora']);
        }

        if ($request->has('estado')) {
            $datos['estado'] = $request->boolean('estado');
        }

        DB::transaction(function () use ($evento, $negocio, $datos) {
            $datos = $this->guardarImagenes($datos, "eventos/{$negocio->uuid}", $evento);
            $evento->update($datos);
        });

        return response()->json(['msg' => 'Evento actualizado correctamente', 'data' => $evento], 201);
    }

    private function guardarImagenes(array $datos, string $directorio, ?Evento $evento = null): array
    {
        foreach (['icono', 'banner'] as $campo) {
            if (! isset($datos[$campo])) {
                unset($datos[$campo]);
                continue;
            }

            $ruta = $datos[$campo]->store($directorio, 'public');
            abort_if($ruta === false, 500, 'No se pudo guardar la imagen.');
            DB::afterRollBack(fn () => Storage::disk('public')->delete($ruta));
            $datos[$campo] = $ruta;

            $anterior = $evento?->{$campo};
            if ($anterior && dirname($anterior) === $directorio) {
                DB::afterCommit(fn () => Storage::disk('public')->delete($anterior));
            }
        }

        return $datos;
    }
}
