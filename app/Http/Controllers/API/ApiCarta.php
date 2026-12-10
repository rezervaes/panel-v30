<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cartas\Carta;
use App\Models\Negocio\Negocio;
use Illuminate\Http\Request;

class ApiCarta extends Controller
{
    public function index()
    {
        return response()->json(Carta::paginate(25));
    }

    public function show(Carta $carta)
    {
        return response()->json($carta);
    }

    public function store(Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['required', 'uuid', 'exists:negocios,uuid'],
            'nombre' => ['required', 'string', 'max:255'],
            'visible' => ['sometimes', 'boolean'],
        ]);

        if (isset($val['negocio_id'])) {
            $val['negocio_id'] = Negocio::whereUuid($val['negocio_id'])->firstOrFail()->id;
        }

        Carta::create($val);

        return response()->json(['msg' => 'Creado']);
    }

    public function update(Carta $carta, Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['sometimes', 'required', 'uuid', 'exists:negocios,uuid'],
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'visible' => ['sometimes', 'boolean'],
        ]);

        if (isset($val['negocio_id'])) {
            $val['negocio_id'] = Negocio::whereUuid($val['negocio_id'])->firstOrFail()->id;
        }

        $carta->update($val);

        return response()->json(['msg' => 'Actualizado']);
    }

    public function destroy(Carta $carta)
    {
        $carta->delete();

        return response()->json(['msg' => 'Eliminado']);
    }
}
