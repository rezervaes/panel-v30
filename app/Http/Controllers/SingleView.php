<?php

namespace App\Http\Controllers;

use App\Models\Evento\Evento;
use App\Models\Negocios\Negocio;
use App\Models\Servicios\Servicio;

class SingleView extends Controller
{
    public function negocio(Negocio $negocio)
    {
        $dias = [
            'monday' => 'Lunes',
            'tuesday' => 'Martes',
            'wednesday' => 'Miércoles',
            'thursday' => 'Jueves',
            'friday' => 'Viernes',
            'saturday' => 'Sábado',
            'sunday' => 'Domingo',
        ];

        $porDia = $negocio->horarios()->orderBy('inicio')->get()->groupBy('dia');
        $horarios = [];
        foreach ($dias as $dia => $nombre) {
            if ($porDia->has($dia)) {
                $horarios[$nombre] = $porDia->get($dia);
            }
        }

        return view('panel.single.negocio.negocio', compact('negocio', 'horarios', 'dias'));
    }

    public function servicio(Servicio $servicio)
    {
        return view('panel.single.servicio.servicio', compact('servicio'));
    }

    public function evento(Evento $evento)
    {
        return view('panel.single.evento.evento', compact('evento'));
    }
}
