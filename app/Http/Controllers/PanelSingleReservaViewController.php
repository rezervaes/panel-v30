<?php

namespace App\Http\Controllers;

use App\Models\Inscripciones\Inscripcion;
use App\Models\Inscripciones\ReservaInscripcion;
use App\Models\Negocio\Negocio;
use App\Models\Negocio\ReservaServicio;
use App\Models\Negocio\Servicio;
use App\Models\Pagos\Liquidacion;
use App\Models\Pagos\Pago;
use App\Models\Suscripciones\ReservaSuscripcion;
use App\Models\Suscripciones\Suscripcion;
use Illuminate\Http\Request;

class PanelSingleReservaViewController extends Controller
{
    public function servicio(ReservaServicio $reserva)
    {
        return view('panel_reserva.servicio.servicio', compact('reserva'));
    }

    public function inscripcion(ReservaInscripcion $reserva)
    {
        return view('panel_reserva.inscripcion.inscripcion', compact('reserva'));
    }

    public function suscripcion(ReservaSuscripcion $reserva)
    {
        return view('panel_reserva.suscripcion.suscripcion', compact('reserva'));
    }

}
