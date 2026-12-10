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
        return view('panel.calendario');
    }

    public function enlaces()
    {
        return view('panel.enlaces');
    }
    
    public function ajustes()
    {
        return view('panel.ajustes');
    }
}
