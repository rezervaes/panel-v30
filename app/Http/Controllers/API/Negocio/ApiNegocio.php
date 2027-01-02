<?php

namespace App\Http\Controllers\API\Negocio;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Negocio\NegocioRequest;
use App\Models\Negocios\Negocio as ModeloNegocio;
use App\Models\Negocios\Negocio;
use App\Models\Reserva\ReservaServicio;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApiNegocio extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json($request->user()->negocios()->with('horarios')->latest('id')->paginate(20));
    }

    public function store(NegocioRequest $request): JsonResponse
    {
        $negocio = DB::transaction(function () use ($request) {
            $datos = $request->safe()->except('horarios');
            $base = Str::slug($datos['nombre']);
            $base = $base === '' ? 'negocio' : $base;
            $slug = substr($base, 0, 255);

            for ($i = 2; Negocio::where('slug', $slug)->exists(); $i++) {
                $sufijo = '-' . $i;
                $slug = substr($base, 0, 255 - strlen($sufijo)) . $sufijo;
            }

            $datos['slug'] = $slug;
            $negocio = $request->user()->negocios()->create($datos);
            $negocio->horarios()->createMany($request->validated('horarios', []));
            $negocio->configuracionesComision()->create(['usuario_id' => $request->user()->id]);

            return $negocio->refresh()->load('horarios');
        });

        return response()->json(['msg' => 'Negocio creado correctamente', 'data' => $negocio], 201);
    }

    public function crearHorario(Request $request, string $negocio): JsonResponse
    {
        $modelo = $this->buscar($request, $negocio);
        $datos = $request->validate(NegocioRequest::reglasHorario(), [
            'fin.after' => 'La hora de fin debe ser posterior a la de inicio.',
        ]);

        return response()->json([
            'msg' => 'Horario añadido correctamente',
            'data' => $modelo->horarios()->create($datos),
        ], 201);
    }

    public function show(Request $request, string $negocio): JsonResponse
    {
        if ($request['query'] == 'servicios') {
            $servicios = Negocio::whereUuid($negocio)->first()->servicios;
            $vista = view('panel.pantallas.calendario.info.selector_servicios', compact('servicios'))->render();

            return response()->json([
                'servicios' => $vista
            ]);
        }

        if ($request['query'] == 'reservas') {
            $negocio = Negocio::whereUuid($negocio)->first();

            $inicio = $request['fecha'] ? Carbon::parse($request['fecha'])->startOfDay() : Carbon::now()->startOfDay();
            $fin = $request['fecha'] ? Carbon::parse($request['fecha'])->endOfDay() : Carbon::now()->endOfDay();

            $reservas = ReservaServicio::where('negocio_id', $negocio->id)->whereBetween('inicio', [$inicio, $fin])->orderBy('inicio')->get();

            $vista = view('panel.pantallas.calendario.info.reservas', compact('reservas'))->render();

            return response()->json([
                'reservas' => $vista
            ]);
        }

        return response()->json(['data' => $this->buscar($request, $negocio)->load('horarios')]);
    }

    public function update(NegocioRequest $request, string $negocio): JsonResponse
    {
        $modelo = DB::transaction(function () use ($request, $negocio) {
            $modelo = $this->buscar($request, $negocio, true);
            $datos = $request->safe()->except(['horarios', 'icono', 'banner']);
            $directorio = "negocios/{$modelo->uuid}";

            foreach (['icono', 'banner'] as $campo) {
                if (! $request->hasFile($campo)) {
                    continue;
                }

                $ruta = $request->file($campo)->store($directorio, 'public');
                abort_if($ruta === false, 500, 'No se pudo guardar la imagen.');
                DB::afterRollBack(fn () => Storage::disk('public')->delete($ruta));
                $datos[$campo] = $ruta;

                $anterior = $modelo->{$campo};
                if ($anterior && dirname($anterior) === $directorio) {
                    DB::afterCommit(fn () => Storage::disk('public')->delete($anterior));
                }
            }

            $modelo->update($datos);

            if ($request->has('horarios')) {
                $modelo->horarios()->delete();
                $modelo->horarios()->createMany($request->validated('horarios'));
            }

            return $modelo->load('horarios');
        });

        return response()->json(['msg' => 'Negocio actualizado correctamente', 'data' => $modelo]);
    }

    public function destroy(Request $request, string $negocio): Response
    {
        DB::transaction(function () use ($request, $negocio) {
            $modelo = $this->buscar($request, $negocio, true);
            abort_if($modelo->servicios()->exists() || $modelo->verificacionesKyc()->exists(),
                409, 'El negocio tiene servicios o verificaciones asociados.');

            $modelo->configuracionesComision()->delete();
            $modelo->delete();
        });

        return response()->noContent();
    }

    private function buscar(Request $request, string $uuid, bool $bloquear = false): ModeloNegocio
    {
        $query = $request->user()->negocios()->where('uuid', $uuid);

        if ($bloquear) {
            $query->lockForUpdate();
        }

        return $query->firstOrFail();
    }

    public function reservas(Negocio $negocio, Request $request)
    {
        abort_if(!$negocio, 'No se ha encontrado', 404);

        // Reservas
        return response()->json([
            'reservas' => $negocio->reservas,
        ]);
    }
}
