<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cartas\ArticuloPregunta;
use App\Models\Cartas\CartaArticulo;
use App\Models\Cartas\Pregunta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiArticuloPregunta extends Controller
{
    public function index()
    {
        return response()->json(ArticuloPregunta::paginate(25));
    }

    public function show(ArticuloPregunta $articuloPregunta)
    {
        return response()->json($articuloPregunta);
    }

    public function store(Request $request)
    {
        $val = $request->validate([
            'articulo_id' => ['required', 'uuid', 'exists:carta_articulo,uuid'],
            'pregunta_id' => ['required_without:preguntas', 'uuid', 'exists:preguntas,uuid'],
            'preguntas' => ['required_without:pregunta_id', 'array', 'min:1'],
            'preguntas.*' => ['required', 'uuid', 'distinct', 'exists:preguntas,uuid'],
        ]);

        $articulo = CartaArticulo::whereUuid($val['articulo_id'])
            ->whereHas('categoria.carta.negocio', fn ($query) => $query->where('usuario_id', $request->user()->id))
            ->firstOrFail();
        $uuids = $val['preguntas'] ?? [$val['pregunta_id']];
        $preguntas = Pregunta::whereIn('uuid', $uuids)
            ->whereHas('carta.negocio', fn ($query) => $query->where('usuario_id', $request->user()->id))
            ->get();
        abort_unless($preguntas->count() === count($uuids), 403);

        DB::transaction(function () use ($articulo, $preguntas) {
            $articulo->preguntas()->syncWithoutDetaching($preguntas->modelKeys());
        });

        return response()->json(['msg' => 'Creado']);
    }

    public function update(ArticuloPregunta $articuloPregunta, Request $request)
    {
        $val = $request->validate([
            'pregunta_id' => ['sometimes', 'required', 'uuid', 'exists:preguntas,uuid'],
            'articulo_id' => ['sometimes', 'required', 'uuid', 'exists:carta_articulo,uuid'],
        ]);

        if (isset($val['pregunta_id'])) {
            $val['pregunta_id'] = Pregunta::whereUuid($val['pregunta_id'])->firstOrFail()->id;
        }

        if (isset($val['articulo_id'])) {
            $val['articulo_id'] = CartaArticulo::whereUuid($val['articulo_id'])->firstOrFail()->id;
        }

        $articuloPregunta->update($val);

        return response()->json(['msg' => 'Actualizado']);
    }

    public function destroy(ArticuloPregunta $articuloPregunta, Request $request)
    {
        abort_unless($articuloPregunta->articulo->categoria->carta->negocio?->usuario_id === $request->user()->id, 403);
        $articuloPregunta->delete();

        return response()->json(['msg' => 'Eliminado']);
    }
}
