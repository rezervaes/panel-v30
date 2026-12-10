<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cartas\Carta;
use App\Models\Cartas\Pregunta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ApiPregunta extends Controller
{
    public function index()
    {
        return response()->json(Pregunta::paginate(25));
    }

    public function show(Pregunta $pregunta)
    {
        return response()->json($pregunta);
    }

    public function store(Request $request)
    {
        $val = $request->validate([
            'opciones' => ['nullable', 'array', 'max:20'],
            'opciones.*' => ['required', 'array:label,precio,icono,visible'],
            'opciones.*.label' => ['required', 'string', 'max:255'],
            'opciones.*.precio' => ['sometimes', 'required', 'numeric', 'min:0', 'max:99999999.99'],
            'opciones.*.icono' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5500'],
            'opciones.*.visible' => ['sometimes', 'boolean'],
            'carta_id' => ['required', 'uuid', 'exists:cartas,uuid'],
            'label' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string', 'max:255'],
            'icono' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5500'],
            'min_sel' => ['sometimes', 'integer', 'min:0', 'max:20'],
            'max_sel' => ['sometimes', 'integer', 'min:0', 'max:20'],
        ]);

        if (isset($val['carta_id'])) {
            $val['carta_id'] = Carta::whereUuid($val['carta_id'])->firstOrFail()->id;
        }

        $opciones = $val['opciones'] ?? [];
        unset($val['opciones']);
        $archivos = [];
        $disk = Storage::disk();
        $guardarIcono = function (array $datos) use ($disk, &$archivos): array {
            if (isset($datos['icono'])) {
                $ruta = $disk->putFile('cartas/preguntas', $datos['icono']);
                if ($ruta === false) {
                    throw new RuntimeException('No se pudo guardar el icono.');
                }
                $archivos[] = $ruta;
                $datos['icono'] = $ruta;
            }

            return $datos;
        };

        try {
            DB::transaction(function () use ($val, $opciones, $guardarIcono) {
                $pregunta = Pregunta::create($guardarIcono($val));
                foreach ($opciones as $opcion) {
                    $pregunta->opciones()->create($guardarIcono($opcion));
                }
            });
        } catch (Throwable $exception) {
            $disk->delete($archivos);
            throw $exception;
        }

        return response()->json(['msg' => 'Creado']);
    }

    public function update(Pregunta $pregunta, Request $request)
    {
        abort_unless($pregunta->carta->negocio?->usuario_id === $request->user()->id, 403);
        $val = $request->validate([
            'carta_id' => ['sometimes', 'required', 'uuid', 'exists:cartas,uuid'],
            'label' => ['sometimes', 'required', 'string', 'max:255'],
            'descripcion' => ['sometimes', 'required', 'string', 'max:255'],
            'icono' => ['sometimes', 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5500'],
            'min_sel' => ['sometimes', 'integer', 'min:0', 'max:20'],
            'max_sel' => ['sometimes', 'integer', 'min:0', 'max:20'],
        ]);

        if (isset($val['carta_id'])) {
            $val['carta_id'] = Carta::whereUuid($val['carta_id'])->whereHas('negocio', fn ($query) => $query->where('usuario_id', $request->user()->id))->firstOrFail()->id;
        }

        $disk = Storage::disk();
        $ruta = null;
        if (! isset($val['icono'])) {
            unset($val['icono']);
        }
        try {
            if (isset($val['icono'])) {
                $ruta = $disk->putFile('cartas/preguntas', $val['icono']);
                if ($ruta === false) {
                    throw new RuntimeException('No se pudo guardar el icono.');
                }
                $val['icono'] = $ruta;
            }
            $pregunta->update($val);
        } catch (Throwable $exception) {
            if ($ruta) {
                $disk->delete($ruta);
            }
            throw $exception;
        }

        return response()->json(['msg' => 'Actualizado']);
    }

    public function destroy(Pregunta $pregunta, Request $request)
    {
        abort_unless($pregunta->carta->negocio?->usuario_id === $request->user()->id, 403);
        $pregunta->delete();

        return response()->json(['msg' => 'Eliminado']);
    }
}
