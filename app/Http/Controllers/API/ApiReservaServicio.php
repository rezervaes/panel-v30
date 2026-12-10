<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Inscripciones\ReservaInscripcion;
use App\Models\Negocio\Empleado;
use App\Models\Negocio\Negocio;
use App\Models\Negocio\ReservaServicio;
use App\Models\Negocio\Servicio;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ApiReservaServicio extends Controller
{
    public function store(Request $request)
    {
        $val = $request->validate([
            'servicio_id' => ['required', 'exists:servicios,uuid'],
            'empleado_id' => ['nullable', 'exists:empleados,uuid'],
            'cliente' => ['required', 'array'],
            'fecha.calendario' => ['required', 'date_format:Y-m-d'],
            'fecha.inicio' => ['required', 'date_format:H:i'],
            'fecha.final' => ['sometimes', 'date_format:H:i'],
            'conf' => ['array'],
            'conf.finalizacion' => ['nullable', 'boolean'],
            'conf.whatsapp' => ['nullable', 'boolean'],
        ]);

        if (isset($val['empleado_id'])) {
            $val['empleado_id'] = Empleado::whereUuid($val['empleado_id'])->first()->id;
        }

        $servicio = Servicio::whereUuid($val['servicio_id'])->first();
        $val['servicio'] = $servicio->only('nombre', 'precio', 'id');
        $val['negocio_id'] = Negocio::whereUuid($servicio->negocio->uuid)->first()->id;
        
        $inicio = Carbon::parse($val['fecha']['inicio'])->translatedFormat('H:i');
        
        if (isset($val['conf']['finalizacion'])) {
            $final = Carbon::parse($val['fecha']['final'])->translatedFormat('H:i');
        }else{
            $final = Carbon::parse($val['fecha']['inicio'])->addMinute($servicio->duracion)->translatedFormat('H:i');
        }

        if (isset($val['conf']['whatsapp'])) {
            $this->enviarWhatsApp($val['cliente']);
        }

        $val['inicio'] = $inicio;
        $val['final'] = $final;

        ReservaServicio::create($val);

        return response()->json([
            'msg' => 'Creado'
        ]);
    }

    public function update(ReservaServicio $reserva, Request $request)
    {
        $val = $request->validate([
            'empleado_id' => ['sometimes', 'exists:empleados,uuid'],
            'estado' => ['required', 'in:pendiente,confirmado,cancelado,terminado'],
        ]);

        if (isset($val['empleado_id'])) {
            $val['empleado_id'] = Empleado::whereUuid($val['empleado_id'])->first()->id;
        }

        $reserva->update($val);

        return response()->json([
            'msg' => 'Actualizado'
        ]);
    }

    # Otras funciones helpers
    
    private function enviarWhatsApp($cliente)
    {
        Log::info($cliente);
    }
}
