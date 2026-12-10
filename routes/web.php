<?php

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
    Route::get('calendario', [PanelViewController::class, 'calendario'])->name('panel.calendario');
    Route::get('enlaces', [PanelViewController::class, 'enlaces'])->name('panel.enlaces');
    Route::get('ajustes', [PanelViewController::class, 'ajustes'])->name('panel.ajustes');
});
