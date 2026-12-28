<?php

namespace App\Http\Controllers\API\Negocio;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Negocio\NegocioRequest;
use App\Models\Negocios\Negocio as ModeloNegocio;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class ApiNegocio extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json($request->user()->negocios()->with('horarios')->latest('id')->paginate(20));
    }

    public function store(NegocioRequest $request): JsonResponse
    {
        $negocio = DB::transaction(function () use ($request) {
            $negocio = $request->user()->negocios()->create($request->safe()->except('horarios'));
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
        return response()->json(['data' => $this->buscar($request, $negocio)->load('horarios')]);
    }

    public function update(NegocioRequest $request, string $negocio): JsonResponse
    {
        $modelo = DB::transaction(function () use ($request, $negocio) {
            $modelo = $this->buscar($request, $negocio, true);
            $modelo->update($request->safe()->except('horarios'));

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
}
