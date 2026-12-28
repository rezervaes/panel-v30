<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PanelViewController extends Controller
{
    public function inicio()
    {
        return view('panel.inicio');
    }

    public function calendario()
    {
        return view('panel.pantallas.calendario.calendario');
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
