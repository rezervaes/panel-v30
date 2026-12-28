<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ModuloView extends Controller
{
    public function servicios()
    {
        return view('panel.modulos.servicios.servicios');
    }
}
