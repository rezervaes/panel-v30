<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModuloView extends Controller
{
    public function servicios()
    {
        $negocios = Auth::user()->negocios;
        return view('panel.modulos.servicios.servicios', compact('negocios'));
    }

    public function pagos()
    {
        $negocios = Auth::user()->negocios;
        return view('panel.modulos.pagos.pagos', compact('negocios'));
    }

    public function eventos()
    {
        $eventos = Auth::user()->negocios->pluck('eventos');
        return view('panel.modulos.eventos.eventos', compact('eventos'));
    }
}
