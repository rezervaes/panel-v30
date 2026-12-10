<?php

namespace App\Http\Controllers\API\Loader;

use App\Http\Controllers\Controller;
use App\Models\Negocio\Negocio;
use App\Models\Negocio\ReservaServicio;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LoaderController extends Controller
{
    public function negocios_reservas_servicios(Request $request, Negocio $negocio)
    {
        $val = $request->validate([
            'negocio' => ['required', 'exists:negocios,uuid'],
            'fecha' => ['required'],
        ]);

        $negocio = Negocio::whereUuid($val['negocio'])->first();
        $inicio = Carbon::parse($val['fecha'])->startOfDay();
        $fin = Carbon::parse($val['fecha'])->endOfDay();
        $reservas = ReservaServicio::where('negocio_id', $negocio->id)->whereBetween('inicio', [$inicio, $fin])->orderBy('inicio', 'asc')->get();

        return view('panel.calendario.tablas.reservas', compact('reservas'))->render();
    }
}
