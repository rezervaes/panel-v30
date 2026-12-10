<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cartas\Pedido;
use App\Models\Negocio\Negocio;
use Illuminate\Http\Request;

class ApiPedido extends Controller
{
    public function index()
    {
        return response()->json(Pedido::paginate(25));
    }

    public function show(Pedido $pedido)
    {
        return response()->json($pedido);
    }

    public function store(Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['required', 'uuid', 'exists:negocios,uuid'],
            'cliente' => ['required', 'array'],
            'pedido' => ['required', 'array'],
            'estado' => ['sometimes', 'in:pendiente,en cocina,preparado,entregado,cancelado'],
            'total' => ['sometimes', 'numeric', 'min:0', 'max:99999999.99'],
            'fecha_recogida' => ['nullable', 'date'],
        ]);

        if (isset($val['negocio_id'])) {
            $val['negocio_id'] = Negocio::whereUuid($val['negocio_id'])->firstOrFail()->id;
        }

        Pedido::create($val);

        return response()->json(['msg' => 'Creado']);
    }

    public function update(Pedido $pedido, Request $request)
    {
        $val = $request->validate([
            'negocio_id' => ['sometimes', 'required', 'uuid', 'exists:negocios,uuid'],
            'cliente' => ['sometimes', 'required', 'array'],
            'pedido' => ['sometimes', 'required', 'array'],
            'estado' => ['sometimes', 'in:pendiente,en cocina,preparado,entregado,cancelado'],
            'total' => ['sometimes', 'numeric', 'min:0', 'max:99999999.99'],
            'fecha_recogida' => ['sometimes', 'nullable', 'date'],
        ]);

        if (isset($val['negocio_id'])) {
            $val['negocio_id'] = Negocio::whereUuid($val['negocio_id'])->firstOrFail()->id;
        }

        $pedido->update($val);

        return response()->json(['msg' => 'Actualizado']);
    }

    public function destroy(Pedido $pedido)
    {
        $pedido->delete();

        return response()->json(['msg' => 'Eliminado']);
    }
}
