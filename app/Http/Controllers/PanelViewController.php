<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PanelViewController extends Controller
{
    public function inicio()
    {
        return view('panel.inicio');
    }

    public function calendario()
    {
        $negocios = Auth::user()->negocios;
        return view('panel.pantallas.calendario.calendario', compact('negocios'));
    }

    public function negocios()
    {
        return view('panel.pantallas.negocios.negocios');
    }
    
    public function ajustes()
    {
        return view('panel.ajustes');
    }
}
