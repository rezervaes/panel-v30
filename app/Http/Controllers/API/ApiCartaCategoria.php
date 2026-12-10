<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cartas\Carta;
use App\Models\Cartas\CartaCategoria;
use Illuminate\Http\Request;

class ApiCartaCategoria extends Controller
{
    public function index()
    {
        return response()->json(CartaCategoria::paginate(25));
    }

    public function show(CartaCategoria $categoria)
    {
        return response()->json($categoria);
    }

    public function store(Request $request)
    {
        $val = $request->validate([
            'carta_id' => ['required', 'uuid', 'exists:cartas,uuid'],
            'nombre' => ['required', 'string', 'max:255'],
        ]);

        if (isset($val['carta_id'])) {
            $val['carta_id'] = Carta::whereUuid($val['carta_id'])->whereHas('negocio', fn ($query) => $query->where('usuario_id', $request->user()->id))->firstOrFail()->id;
        }

        CartaCategoria::create($val);

        return response()->json(['msg' => 'Creado']);
    }

    public function update(CartaCategoria $categoria, Request $request)
    {
        abort_unless($categoria->carta->negocio?->usuario_id === $request->user()->id, 403);
        $val = $request->validate([
            'carta_id' => ['sometimes', 'required', 'uuid', 'exists:cartas,uuid'],
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
        ]);

        if (isset($val['carta_id'])) {
            $val['carta_id'] = Carta::whereUuid($val['carta_id'])->whereHas('negocio', fn ($query) => $query->where('usuario_id', $request->user()->id))->firstOrFail()->id;
        }

        $categoria->update($val);

        return response()->json(['msg' => 'Actualizado']);
    }

    public function destroy(CartaCategoria $categoria)
    {
        $categoria->delete();

        return response()->json(['msg' => 'Eliminado']);
    }
}
