<?php

use App\Http\Controllers\API\ApiCarta;
use App\Http\Controllers\API\ApiCartaCategoria;
use App\Http\Controllers\API\ApiCartaArticulo;
use App\Http\Controllers\API\ApiPregunta;
use App\Http\Controllers\API\ApiPreguntaOpcion;
use App\Http\Controllers\API\ApiArticuloPregunta;
use App\Http\Controllers\API\ApiCuentaCobro;
use App\Http\Controllers\API\ApiEmpleado;
use App\Http\Controllers\API\ApiEvento;
use App\Http\Controllers\API\ApiEventoEntrada;
use App\Http\Controllers\API\ApiEventoReserva;
use App\Http\Controllers\API\ApiEventoTopping;
use App\Http\Controllers\API\ApiInscripcion;
use App\Http\Controllers\API\ApiInscripcionProducto;
use App\Http\Controllers\API\ApiLiquidacion;
use App\Http\Controllers\API\ApiNegocio;
use App\Http\Controllers\API\ApiNegocioHorario;
use App\Http\Controllers\API\ApiPago;
use App\Http\Controllers\API\ApiPedido;
use App\Http\Controllers\API\ApiReservaInscripcion;
use App\Http\Controllers\API\ApiReservaServicio;
use App\Http\Controllers\API\ApiReservaSuscripcion;
use App\Http\Controllers\API\ApiServicio;
use App\Http\Controllers\API\ApiSuscripcion;
use App\Http\Controllers\API\Loader\LoaderController;
use App\Http\Controllers\API\StripeWebhookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DobleFactorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('stripe/webhook', \App\Http\Controllers\API\StripeWebhookController::class)->name('stripe.webhook');

Route::prefix('auth')->middleware('web')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('auth.login');
    Route::post('registro', [AuthController::class, 'registro'])->name('auth.registro');
    Route::post('logout', [AuthController::class, 'logout'])->name('auth.logout');

    # Doble factor
    Route::apiResource('doblefactor', DobleFactorController::class)->middleware('auth')->names('api.doblefactor');
});

Route::prefix('act')->middleware('web')->group(function () {
    Route::post('usuario', [AuthController::class, 'act_usuario'])->name('auth.act.usuario');
    Route::post('pass', [AuthController::class, 'act_pass'])->name('auth.act.pass');
});

Route::prefix('v1')->middleware('web')->group(function () {
    Route::apiResource('negocio', ApiNegocio::class)->middleware('auth')->names('api.negocio');
    Route::middleware(['auth', 'can:manage,negocio'])->scopeBindings()->group(function () {
        Route::apiResource('negocio.horarios', ApiNegocioHorario::class)
            ->parameters(['horarios' => 'horario'])->names('api.negocio.horario');
    });
    Route::apiResource('servicio', ApiServicio::class)->middleware('auth')->names('api.servicio');
    Route::apiResource('pago', ApiPago::class)->middleware('auth')->names('api.pago');
    Route::apiResource('empleado', ApiEmpleado::class)->middleware('auth')->names('api.empleado');
    Route::apiResource('liquidacion', ApiLiquidacion::class)->middleware('auth')->names('api.liquidacion');
    Route::apiResource('cuentaCobro', ApiCuentaCobro::class)->middleware('auth')->names('api.cuentaCobro');
    Route::apiResource('inscripcion', ApiInscripcion::class)->middleware('auth')->names('api.inscripcion');
    Route::apiResource('inscripcion/producto', ApiInscripcionProducto::class)->middleware('auth')->names('api.inscripcion.producto');
    Route::apiResource('suscripcion', ApiSuscripcion::class)->middleware('auth')->names('api.suscripcion');

    # Cartas
    Route::apiResource('carta/categoria', ApiCartaCategoria::class)->middleware('auth')->parameters(['categoria' => 'categoria'])->names('api.carta.categoria');
    Route::apiResource('carta/articulo', ApiCartaArticulo::class)->middleware('auth')->parameters(['articulo' => 'articulo'])->names('api.carta.articulo');
    Route::apiResource('carta/pregunta', ApiPregunta::class)->middleware('auth')->parameters(['pregunta' => 'pregunta'])->names('api.carta.pregunta');
    Route::apiResource('carta/pregunta-opcion', ApiPreguntaOpcion::class)->middleware('auth')->parameters(['pregunta-opcion' => 'opcion'])->names('api.carta.pregunta-opcion');
    Route::apiResource('carta/articulo-pregunta', ApiArticuloPregunta::class)->middleware('auth')->parameters(['articulo-pregunta' => 'articuloPregunta'])->names('api.carta.articulo-pregunta');

    Route::apiResource('carta', ApiCarta::class)->middleware('auth')->parameters(['carta' => 'carta'])->names('api.carta');

    # Eventos
    Route::middleware('auth')->group(function () {
        Route::apiResource('evento', ApiEvento::class)->only(['index', 'store'])->names('api.evento');

        Route::middleware('can:manage,evento')->scopeBindings()->group(function () {
            Route::apiResource('evento', ApiEvento::class)->except(['index', 'store'])->names('api.evento');
            Route::apiResource('evento.entradas', ApiEventoEntrada::class)->parameters(['entradas' => 'entrada'])->names('api.evento.entrada');
            Route::apiResource('evento.toppings', ApiEventoTopping::class)->parameters(['toppings' => 'topping'])->names('api.evento.topping');
            Route::apiResource('evento.reservas', ApiEventoReserva::class)->parameters(['reservas' => 'reserva'])->names('api.evento.reserva');
        });
    });

    # Reservas
    Route::apiResource('reserva/servicio', ApiReservaServicio::class)->middleware('auth')->parameters(['servicio' => 'reserva'])->names('api.reserva.servicio');
    Route::apiResource('reserva/inscripcion', ApiReservaInscripcion::class)->middleware('auth')->parameters(['inscripcion'])->names('api.reserva.inscripcion');
    Route::apiResource('reserva/suscripcon', ApiReservaSuscripcion::class)->middleware('auth')->names('api.reserva.suscripcon');
    Route::apiResource('reserva/pedido', ApiPedido::class)->middleware('auth')->parameters(['pedido' => 'pedido'])->names('api.pedido');
});

Route::prefix('loader')->middleware('web')->group(function () {
    Route::get('r/servicios/{negocio}', [LoaderController::class, 'negocios_reservas_servicios'])->name('loader.negocio.reservas.servicios');
});
