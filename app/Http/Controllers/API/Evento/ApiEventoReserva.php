<?php

namespace App\Http\Controllers\API\Evento;

use App\Http\Controllers\Controller;
use App\Models\Evento\Entrada;
use App\Models\Evento\Evento;
use App\Models\Reserva\ReservaEvento;
use Illuminate\Http\Request;

class ApiEventoReserva extends Controller
{

    // SHOW
    public function show(Evento $evento, ReservaEvento $reserva)
    {
        abort_if(!$reserva, 404, 'No se ha encontrado reserva');

        return response()->json([
            'reserva' => view('panel.single.evento.info.info_reserva', compact('reserva'))->render()
        ]);
    }

    // store
    public function store(Request $request, Evento $evento)
    {
       $val = $request->validate([
            'cliente' => ['required', 'array'],
            'cliente.nombre' => ['required', 'string'],
            'cliente.apellido' => ['required', 'string'],
            'cliente.email' => ['required', 'email'],
            'cantidad' => ['required', 'min:1', 'integer'],
            'entrada' => ['required', 'uuid'],
        ]);

        $val['evento_id'] = $evento->id;

        foreach (['nombre', 'apellido'] as $campo) {
            $val['cliente'][$campo] = mb_convert_case($val['cliente'][$campo], MB_CASE_TITLE, 'UTF-8');
        }

        // Sets
        $entrada = Entrada::whereUuid($val['entrada'])->first();

        // Pedido
        $val['pedido'] = [
            'entrada' => $entrada->nombre,
            'precio' => $entrada->precio,
            'cantidad' => $val['cantidad'],
        ];

        $reserva = ReservaEvento::create($val);

        return response()->json([
            'msg' => 'Reserva efectuada'
        ]);
    }
}
