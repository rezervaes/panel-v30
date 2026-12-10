<?php

namespace App\Http\Controllers;

use App\Models\Pagos\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanelViewController extends Controller
{
    public function inicio()
    {
        return view('panel.inicio');
    }

    public function negocios()
    {
        $negocios = Auth::user()->negocios->sortBy('id')->values();
        return view('panel.negocios.negocios', compact('negocios'));
    }
    
    public function servicios()
    {
        $negocios = Auth::user()->negocios;
        return view('panel.servicios.servicios', compact('negocios'));
    }

    public function inscripciones()
    {
        $inscripciones = Auth::user()->negocios->pluck('inscripciones')->flatten()->sortByDesc('id')->values();
        return view('panel.inscripciones.inscripciones', compact('inscripciones'));
    }

    public function suscripciones()
    {
        $suscripciones = Auth::user()->negocios->pluck('suscripciones')->flatten()->sortByDesc('id')->values();
        return view('panel.suscripciones.suscripciones', compact('suscripciones'));
    }

    public function pagos()
    {
        $pagos = Auth::user()->negocios->pluck('pagos')->flatten()->sortByDesc('id')->values();
        return view('panel.pagos.pagos', compact('pagos'));
    }

    public function liquidaciones()
    {
        $liquidaciones = Auth::user()->negocios->pluck('liquidaciones')->flatten()->sortByDesc('id')->values();
        return view('panel.liquidaciones.liquidaciones', compact('liquidaciones'));
    }

    public function cartas()
    {
        $cartas = Auth::user()->negocios->pluck('cartas')->flatten()->sortByDesc('id')->values();
        return view('panel.cartas.cartas', compact('cartas'));
    }

    public function pedidos()
    {
        $pedidos = Auth::user()->negocios->pluck('pedidos')->flatten()->sortByDesc('id')->values();
        return view('panel.pedidos.pedidos', compact('pedidos'));
    }

    public function eventos()
    {
        $eventos = Auth::user()->negocios->pluck('eventos')->flatten()->sortByDesc('id')->values();
        return view('panel.eventos.eventos', compact('eventos'));
    }

    public function calendario()
    {
        $negocios = Auth::user()->negocios->sortBy('id')->values();
        return view('panel.calendario.calendario', compact('negocios'));
    }
    
    public function ajustes()
    {
        return view('panel.ajustes');
    }
}
