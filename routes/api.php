<?php

use App\Http\Controllers\API\Evento\ApiEvento;
use App\Http\Controllers\API\Evento\ApiEventoEntrada;
use App\Http\Controllers\API\Evento\ApiEventoReserva;
use App\Http\Controllers\API\Negocio\ApiNegocio;

use App\Http\Controllers\API\Negocio\KYC\ApiNegocioKyc;
use App\Http\Controllers\API\Pago\ApiPago;
use App\Http\Controllers\API\Reserva\ApiReservaServicio;
use App\Http\Controllers\API\Servicio\ApiServicio;
use App\Http\Controllers\API\Webhook\ApiWebhookDidit;
use App\Http\Controllers\API\Webhook\ApiWebhookStripe;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::prefix('webhook')->group(function () {
    Route::post('didit', [ApiWebhookDidit::class, 'didit'])->name('webhook.didit');
    Route::post('stripe', ApiWebhookStripe::class)->name('webhook.stripe');
});

Route::prefix('auth')->middleware('web')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('registro', [AuthController::class, 'registro'])->name('auth.registro');
    Route::post('logout', [AuthController::class, 'logout'])->name('auth.logout');
});

Route::prefix('act')->middleware('web')->group(function () {
    Route::post('usuario', [AuthController::class, 'act_usuario'])->name('auth.act.usuario');
    Route::post('pass', [AuthController::class, 'act_pass'])->name('auth.act.pass');
});

Route::prefix('v1')->middleware(['web', 'auth'])->group(function () {
    # Horarios
    Route::post('negocio/{negocio}/horarios', [ApiNegocio::class, 'crearHorario'])
    ->whereUuid('negocio')
    ->name('api.negocio.horarios.store');

    # Horarios
    Route::get('negocio/{negocio}/reservas', [ApiNegocio::class, 'reservas'])
        ->whereUuid('negocio')
        ->name('api.negocio.reservas');

    # Negocios
    Route::apiResource('negocio', ApiNegocio::class)
    ->whereUuid('negocio')
    ->names('api.negocio');

    # KYC (Negocio)
    Route::post('negocio/{negocio:uuid}/kyc', [ApiNegocioKyc::class, 'store'])
    ->whereUuid('negocio')
    ->name('api.negocio.kyc.store');

    # Servicio (show)
    Route::apiResource('servicio', ApiServicio::class)
        ->middlewareFor('store', \App\Http\Middleware\BindServicioNegocio::class)
        ->scoped(['servicio' => 'uuid', 'negocio' => 'uuid'])
        ->names('api.servicio');

    # Reserva servicios
    Route::apiResource('reserva', ApiReservaServicio::class)->names('api.reserva.servicio');

    # Pagos
    Route::apiResource('pago', ApiPago::class)->names('api.pago');

    # Evento
    Route::apiResource('evento', ApiEvento::class)->names('api.evento');

    # Evento reserva
    Route::apiResource('evento/{evento}/reserva', ApiEventoReserva::class)->names('api.evento.reserva');

    # Entrada
    Route::apiResource('evento/{evento}/entrada', ApiEventoEntrada::class)->parameters('entrada')->names('api.evento.entrada');
});

