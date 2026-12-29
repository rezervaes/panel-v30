<?php

namespace App\Http\Controllers\API\Reserva;

use App\Http\Controllers\Controller;
use App\Models\Negocios\Negocio;
use App\Models\Reserva\ReservaServicio;
use App\Models\Servicios\Servicio;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiReservaServicio extends Controller
{
    // Show
    public function show(ReservaServicio $reserva, Request $request)
    {
        abort_unless($request->user()->negocios()->whereKey($reserva->negocio_id)->exists(), 404);

        $vista = view('panel.pantallas.calendario.info.info_reserva', compact('reserva'))->render();

        return response()->json([
            'reserva' => $vista,
        ]);
    }

    // PUT
    public function update(ReservaServicio $reserva, Request $request)
    {
        abort_unless($request->user()->negocios()->whereKey($reserva->negocio_id)->exists(), 404);

        $val = $request->validate([
            'fecha' => ['date_format:Y-m-d', 'required'],
            'hora.inicio' => ['date_format:H:i', 'required'],
            'hora.fin' => ['nullable', 'date_format:H:i', 'after:hora.inicio'],
            'estado' => ['required', 'in:pendiente,confirmado,cancelado,terminado'],
        ]);

        $inicio = Carbon::parse($val['fecha'].' '.$val['hora']['inicio']);
        if (isset($val['hora']['fin'])) {
            $fin = Carbon::parse($val['fecha'].' '.$val['hora']['fin']);
        } else {
            $duracion = Carbon::parse($reserva->inicio)->diffInSeconds(Carbon::parse($reserva->fin));
            $fin = $inicio->copy()->addSeconds($duracion);
        }

        $val['inicio'] = $inicio;
        $val['fin'] = $fin;

        $reserva->update($val);

        return response()->json([
            'msg' => 'Actualizado',
        ]);
    }

    // Store
    public function store(Request $request): JsonResponse
    {
        $val = $request->validate([
            'cliente' => ['array', 'required'],
            'cliente.nombre' => ['string', 'required'],
            'cliente.apellido' => ['string', 'required'],
            'cliente.email' => ['email', 'nullable'],
            #
            'negocio' => ['required', 'uuid', 'exists:negocios,uuid'],
            'servicio' => ['required', 'uuid', 'exists:servicios,uuid'],
            #
            'fecha' => ['date', 'required'],
            'hora.inicio' => ['date_format:H:i', 'required'],
            'hora.fin' => ['nullable', 'date_format:H:i', 'after:hora.inicio'],
        ]);

        // Procesamiento de datos
        $negocio = Negocio::whereUuid($val['negocio'])->first();
        $servicio = Servicio::whereUuid($val['servicio'])->first();
        $cliente = $val['cliente'];

        // Mayusculas primero para clientes
        foreach (['nombre', 'apellido'] as $campo) {
            $cliente[$campo] = mb_convert_case($cliente[$campo], MB_CASE_TITLE, 'UTF-8');
        }

        // Comprobador legítimo
        $negocio = $request->user()->negocios()
            ->whereUuid($val['negocio'])
            ->firstOrFail();

        $servicio = $negocio->servicios()
            ->whereUuid($val['servicio'])
            ->firstOrFail();

        // Seteo de fechas
        $inicio = Carbon::parse($val['fecha'] . ' ' . $val['hora']['inicio']);
        $fin = !empty($val['hora']['fin']) ? Carbon::parse($val['fecha'] . ' ' . $val['hora']['fin']) : $inicio->copy()->addMinutes($servicio->duracion);
       
        // Procesamiento de reserva
        try {
            $reserva = ReservaServicio::create([
                'servicio' => [$servicio->only([
                    'uuid',
                    'nombre',
                    'precio',
                    'duracion',
                ])],
                'cliente' => $cliente,
                'negocio_id' => $negocio->id,
                'inicio' => $inicio,
                'fin' => $fin,
                'monto' => $servicio->precio,
            ]);
        } catch (\Throwable $th) {
            report($th);
            abort(500, 'No se ha podido crear la reserva');
        }

        return response()->json([
            'reserva' => $reserva
        ]);
    }
}
