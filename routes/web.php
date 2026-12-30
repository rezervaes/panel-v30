<?php

use App\Http\Controllers\ModuloView;
use App\Http\Controllers\PanelViewController;
use App\Http\Controllers\SingleView;
use App\Http\Controllers\ViewController;
use Illuminate\Support\Facades\Route;

Route::get('/', function(){
    return redirect('login');
});

Route::get('/didit/callback', function (Illuminate\Http\Request $request) {
    $data = $request->validate(['negocio' => 'required|uuid']);
    $negocio = $request->user()->negocios()->where('uuid', $data['negocio'])->firstOrFail();

    return redirect()->route('single.negocio', $negocio);
})->middleware('auth')->name('didit.callback');

Route::get('/login', [ViewController::class, 'login'])->name('login');
Route::get('/registro', [ViewController::class, 'registro'])->name('registro');

Route::prefix('panel')->middleware('auth')->group(function () {
    Route::get('inicio', [PanelViewController::class, 'inicio'])->name('panel.inicio');
    Route::get('negocios', [PanelViewController::class, 'negocios'])->name('panel.negocios');
    Route::get('calendario', [PanelViewController::class, 'calendario'])->name('panel.calendario');
    Route::get('ajustes', [PanelViewController::class, 'ajustes'])->name('panel.ajustes');
});

Route::prefix('panel/m/')->middleware('auth')->group(function () {
    Route::get('servicios', [ModuloView::class, 'servicios'])->name('modulo.servicios');
    Route::get('pagos', [ModuloView::class, 'pagos'])->name('modulo.pagos');
    Route::get('eventos', [ModuloView::class, 'eventos'])->name('modulo.eventos');
});

Route::prefix('single')->group(function () {
    Route::get('negocio/{negocio}', [SingleView::class, 'negocio'])->name('single.negocio');
    Route::get('servicio/{servicio}', [SingleView::class, 'servicio'])->name('single.servicio');
    Route::get('evento/{evento}', [SingleView::class, 'evento'])->name('single.evento');
});
