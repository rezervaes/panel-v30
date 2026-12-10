<?php

use App\Http\Controllers\PanelSingleReservaViewController;
use App\Http\Controllers\PanelSingleViewController;
use App\Http\Controllers\PanelViewController;
use App\Http\Controllers\ViewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return redirect('login');
})->name('login');

Route::get('/login', [ViewController::class, 'login'])->name('login');
Route::get('/registro', [ViewController::class, 'registro'])->name('registro');

Route::prefix('panel')->middleware('auth')->group(function () {
    Route::get('inicio', [PanelViewController::class, 'inicio'])->name('panel.inicio');
    Route::get('negocios', [PanelViewController::class, 'negocios'])->name('panel.negocios');
    Route::get('servicios', [PanelViewController::class, 'servicios'])->name('panel.servicios');
    Route::get('inscripciones', [PanelViewController::class, 'inscripciones'])->name('panel.inscripciones');
    Route::get('suscripciones', [PanelViewController::class, 'suscripciones'])->name('panel.suscripciones');
    Route::get('pagos', [PanelViewController::class, 'pagos'])->name('panel.pagos');
    Route::get('liquidaciones', [PanelViewController::class, 'liquidaciones'])->name('panel.liquidaciones');
    Route::get('cartas', [PanelViewController::class, 'cartas'])->name('panel.cartas');
    Route::get('pedidos', [PanelViewController::class, 'pedidos'])->name('panel.pedidos');
    Route::get('eventos', [PanelViewController::class, 'eventos'])->name('panel.eventos');
    Route::get('calendario', [PanelViewController::class, 'calendario'])->name('panel.calendario');
    Route::get('ajustes', [PanelViewController::class, 'ajustes'])->name('panel.ajustes');
});

Route::prefix('panel/single')->middleware('auth')->group(function () {
    Route::get('negocio/{negocio}', [PanelSingleViewController::class, 'negocio'])->can('manage', 'negocio')->name('single.negocio');
    Route::get('empleado/{empleado}', [PanelSingleViewController::class, 'empleado'])->name('single.empleado');
    Route::get('servicio/{servicio}', [PanelSingleViewController::class, 'servicio'])->name('single.servicio');
    Route::get('inscripcion/{inscripcion}', [PanelSingleViewController::class, 'inscripcion'])->name('single.inscripcion');
    Route::get('inscripcion/producto/{producto}', [PanelSingleViewController::class, 'producto'])->name('single.producto');
    Route::get('suscripcion/{suscripcion}', [PanelSingleViewController::class, 'suscripcion'])->name('single.suscripcion');
    Route::get('pago/{pago}', [PanelSingleViewController::class, 'pagos'])->name('single.pago');
    #
    Route::get('evento/{evento}', [PanelSingleViewController::class, 'evento'])->can('manage', 'evento')->name('single.evento');
    #
    Route::get('carta/{carta}', [PanelSingleViewController::class, 'carta'])->name('single.carta');
    Route::get('carta/categoria/{categoria}', [PanelSingleViewController::class, 'categoria'])->name('single.carta.categoria');
    Route::get('carta/articulo/{articulo}', [PanelSingleViewController::class, 'articulo'])->name('single.carta.articulo');
    Route::get('carta/pregunta/{pregunta}', [PanelSingleViewController::class, 'pregunta'])->name('single.carta.pregunta');
});

Route::prefix('panel/single/r')->middleware('auth')->group(function () {
    Route::get('servicio/{reserva}', [PanelSingleReservaViewController::class, 'servicio'])->name('single.reserva.servicio');
    Route::get('inscripcion/{reserva}', [PanelSingleReservaViewController::class, 'inscripcion'])->name('single.reserva.inscripcion');
    Route::get('suscripcion/{reserva}', [PanelSingleReservaViewController::class, 'suscripcion'])->name('single.reserva.suscripcion');
});
