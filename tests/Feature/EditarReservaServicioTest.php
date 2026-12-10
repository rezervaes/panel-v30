<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EditarReservaServicioTest extends TestCase
{
    public function test_form_can_update_reservation_state_without_sending_an_employee(): void
    {
        Schema::create('reservas_servicios', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->string('estado');
            $table->unsignedBigInteger('empleado_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        try {
            $uuid = '6bf4efc6-3876-4b4d-9bb9-e980b387944e';
            DB::table('reservas_servicios')->insert(['uuid' => $uuid, 'estado' => 'pendiente', 'empleado_id' => 7]);
            $user = new User;
            $user->id = 1;
            $this->actingAs($user);
            $url = route('api.reserva.servicio.update', ['reserva' => $uuid]);
            $this->assertStringEndsWith('/api/v1/reserva/servicio/'.$uuid, $url);

            foreach (['confirmado', 'terminado'] as $estado) {
                $this->postJson($url, ['_method' => 'PUT', 'estado' => $estado])->assertOk();
                $this->assertDatabaseHas('reservas_servicios', ['uuid' => $uuid, 'estado' => $estado, 'empleado_id' => 7]);
            }

            $this->putJson($url, ['estado' => 'incorrecto'])->assertUnprocessable();
        } finally {
            Schema::dropIfExists('reservas_servicios');
        }
    }
}
