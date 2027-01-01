<?php

namespace App\Http\Controllers\API\Evento;

use App\Http\Controllers\Controller;
use App\Models\Evento\Entrada;
use App\Models\Evento\Evento;
use Illuminate\Http\Request;

class ApiEventoEntrada extends Controller
{
    // SHOW
    public function show(Evento $evento, Entrada $entrada)
    {
        abort_if(!$entrada, 404, 'No se ha encontrado entrada');

        return response()->json([
            'entrada' => view('panel.single.evento.info.info_entrada', compact('entrada'))->render()
        ]);
    }

    // Store
    public function store(Evento $evento, Request $request)
    {
        abort_unless($request->user()->negocios()->whereKey($evento->negocio_id)->exists(), 404);

        // Validar
        $val = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'descripcion' => ['required', 'string', 'max:300'],
            'precio' => ['required', 'min:0', 'max:10000'],
            'banner' => ['nullable', 'file', 'mimes:jpg,png,jpeg'],
            'icono' => ['nullable', 'file', 'mimes:jpg,png,jpeg'],
            'visible' => ['nullable', 'boolean'],
            'stockable' => ['nullable', 'boolean'],
            'stock' => ['nullable', 'min:1', 'required_without:stockable'],
        ]);

        $val['visible'] = $request->boolean('visible');
        $val['evento_id'] = $evento->id;

        // Evento
        $entrada = Entrada::create($val);

        // Response
        return response()->json([
            'msg' => 'Creado'
        ]);
    }


    // Store
    public function update(Evento $evento, Entrada $entrada, Request $request)
    {
        abort_unless($request->user()->negocios()->whereKey($evento->negocio_id)->exists(), 404);

        // Validar
        $val = $request->validate([
            'nombre' => ['nullable', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:300'],
            'precio' => ['nullable', 'min:0', 'max:10000'],
            'banner' => ['nullable', 'file', 'mimes:jpg,png,jpeg'],
            'icono' => ['nullable', 'file', 'mimes:jpg,png,jpeg'],
            'visible' => ['nullable', 'boolean'],
            'stockable' => ['nullable', 'boolean'],
            'stock' => ['nullable', 'min:1', 'required_without:stockable'],
        ]);

        $val['visible'] = $request->boolean('visible');
        $val['evento_id'] = $evento->id;

        // Evento
        $entrada->update($val);

        // Response
        return response()->json([
            'msg' => 'Actualizado'
        ]);
    }
}
