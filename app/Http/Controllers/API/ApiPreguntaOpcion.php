<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cartas\Pregunta;
use App\Models\Cartas\PreguntaOpcion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ApiPreguntaOpcion extends Controller
{
    public function index()
    {
        return response()->json(PreguntaOpcion::paginate(25));
    }

    public function show(PreguntaOpcion $opcion, Request $request)
    {
        abort_unless($opcion->pregunta->carta->negocio?->usuario_id === $request->user()->id, 403);

        return response()->json($opcion);
    }

    public function store(Request $request)
    {
        $val = $request->validate([
            'opciones' => ['required_without:label', 'array', 'min:1', 'max:20'],
            'opciones.*' => ['required', 'array:label,precio,icono,visible'],
            'opciones.*.label' => ['required', 'string', 'max:255'],
            'opciones.*.precio' => ['sometimes', 'required', 'numeric', 'min:0', 'max:99999999.99'],
            'opciones.*.icono' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5500'],
            'opciones.*.visible' => ['sometimes', 'boolean'],
            'pregunta_id' => ['required', 'uuid', 'exists:preguntas,uuid'],
            'label' => ['required_without:opciones', 'string', 'max:255'],
            'icono' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5500'],
            'precio' => ['sometimes', 'numeric', 'min:0', 'max:99999999.99'],
            'visible' => ['sometimes', 'boolean'],
        ]);

        $pregunta = Pregunta::whereUuid($val['pregunta_id'])
            ->whereHas('carta.negocio', fn ($query) => $query->where('usuario_id', $request->user()->id))
            ->firstOrFail();
        unset($val['pregunta_id']);
        $opciones = $val['opciones'] ?? [$val];
        $disk = Storage::disk();
        $archivos = [];
        try {
            DB::transaction(function () use ($pregunta, $opciones, $disk, &$archivos) {
                foreach ($opciones as $opcion) {
                    if (isset($opcion['icono'])) {
                        $ruta = $disk->putFile('cartas/preguntas', $opcion['icono']);
                        if ($ruta === false) {
                            throw new RuntimeException('No se pudo guardar el icono.');
                        }
                        $archivos[] = $ruta;
                        $opcion['icono'] = $ruta;
                    }
                    $pregunta->opciones()->create($opcion);
                }
            });
        } catch (Throwable $exception) {
            $disk->delete($archivos);
            throw $exception;
        }

        return response()->json(['msg' => 'Creado']);
    }

    public function update(PreguntaOpcion $opcion, Request $request)
    {
        abort_unless($opcion->pregunta->carta->negocio?->usuario_id === $request->user()->id, 403);
        $val = $request->validate([
            'pregunta_id' => ['sometimes', 'required', 'uuid', 'exists:preguntas,uuid'],
            'label' => ['sometimes', 'required', 'string', 'max:255'],
            'icono' => ['sometimes', 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5500'],
            'precio' => ['sometimes', 'numeric', 'min:0', 'max:99999999.99'],
            'visible' => ['sometimes', 'boolean'],
        ]);

        if (isset($val['pregunta_id'])) {
            $val['pregunta_id'] = Pregunta::whereUuid($val['pregunta_id'])->whereHas('carta.negocio', fn ($query) => $query->where('usuario_id', $request->user()->id))->firstOrFail()->id;
        }

        $disk = Storage::disk();
        $ruta = null;
        // An empty file field leaves the existing icon in place.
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
            $opcion->update($val);
        } catch (Throwable $exception) {
            if ($ruta) {
                $disk->delete($ruta);
            }
            throw $exception;
        }

        return response()->json(['msg' => 'Actualizado']);
    }

    public function destroy(PreguntaOpcion $opcion, Request $request)
    {
        abort_unless($opcion->pregunta->carta->negocio?->usuario_id === $request->user()->id, 403);
        $opcion->delete();

        return response()->json(['msg' => 'Eliminado']);
    }
}
