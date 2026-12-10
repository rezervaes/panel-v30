<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->middleware('web')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('registro', [AuthController::class, 'registro'])->name('auth.registro');
    Route::post('logout', [AuthController::class, 'logout'])->name('auth.logout');
});

Route::prefix('act')->middleware('web')->group(function () {
    Route::post('usuario', [AuthController::class, 'act_usuario'])->name('auth.act.usuario');
    Route::post('pass', [AuthController::class, 'act_pass'])->name('auth.act.pass');
});