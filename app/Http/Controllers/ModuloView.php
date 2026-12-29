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
}
