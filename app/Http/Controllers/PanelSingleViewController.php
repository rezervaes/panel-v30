<?php

namespace App\Http\Controllers;

use App\Models\Cartas\Carta;
use App\Models\Cartas\CartaArticulo;
use App\Models\Cartas\CartaCategoria;
use App\Models\Cartas\Pregunta;
use App\Models\Evento\Evento;
use App\Models\Inscripciones\Inscripcion;
use App\Models\Inscripciones\InscripcionProducto;
use App\Models\Negocio\Empleado;
use App\Models\Negocio\Negocio;
use App\Models\Negocio\Servicio;
use App\Models\Pagos\Liquidacion;
use App\Models\Pagos\Pago;
use App\Models\Suscripciones\Suscripcion;
use Illuminate\Http\Request;

class PanelSingleViewController extends Controller
{
    public function negocio(Negocio $negocio)
    {
        return view('panel_single.negocio.negocio', compact('negocio'));
    }

    public function empleado(Empleado $empleado)
    {
        return view('panel_single.empleado.empleado', compact('empleado'));
    }

    public function servicio(Servicio $servicio) // Realizado
    {
        return view('panel_single.servicio.servicio', compact('servicio'));
    }

    public function inscripcion(Inscripcion $inscripcion)
    {
        return view('panel_single.inscripcion.inscripcion', compact('inscripcion'));
    }

    public function producto(InscripcionProducto $producto)
    {
        return view('panel_single.producto.producto', compact('producto'));
    }

    public function suscripcion(Suscripcion $suscripcion)
    {
        return view('panel_single.suscripcion.suscripcion', compact('suscripcion'));
    }

    public function pagos(Pago $pago)
    {
        return view('panel_single.pago.pago', compact('pago'));
    }

    public function liquidacion(Liquidacion $liquidacion)
    {
        return view('panel_single.liquidacion.liquidacion', compact('liquidacion'));
    }

    public function carta(Carta $carta)
    {
        return view('panel_single.carta.carta', compact('carta'));
    }

    public function evento(Evento $evento)
    {
        $evento->load([
            'negocio',
            'entradas' => fn ($query) => $query->orderBy('nombre'),
            'toppings' => fn ($query) => $query->with('entrada')->latest('id'),
            'reservas' => fn ($query) => $query->latest('id'),
        ]);

        return view('panel_single.evento.evento', compact('evento'));
    }

    public function categoria(CartaCategoria $categoria)
    {
        abort_unless($categoria->carta->negocio?->usuario_id === auth()->id(), 403);
        $categoria->load(['carta', 'articulos']);

        return view('panel_single.carta_categoria.categoria', compact('categoria'));
    }

    public function articulo(CartaArticulo $articulo)
    {
        abort_unless($articulo->categoria->carta->negocio?->usuario_id === auth()->id(), 403);
        $articulo->load('preguntas');
        $preguntasDisponibles = Pregunta::whereHas('carta.negocio', fn ($query) => $query->where('usuario_id', auth()->id()))
            ->whereNotIn('id', $articulo->preguntas->modelKeys())
            ->orderBy('label')->get();

        return view('panel_single.carta_articulo.articulo', compact('articulo', 'preguntasDisponibles'));
    }

    public function pregunta(Pregunta $pregunta)
    {
        abort_unless($pregunta->carta->negocio?->usuario_id === auth()->id(), 403);
        $pregunta->load('opciones');

        return view('panel_single.carta_pregunta.pregunta', compact('pregunta'));
    }

}
