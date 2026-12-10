<?php

namespace Tests\Feature;

use App\Models\Negocio\Servicio;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ServicioReservasTest extends TestCase
{
    public function test_it_retrieves_only_active_reservations_for_the_service_json_id(): void
    {
        Schema::create('reservas_servicios', function (Blueprint $table) {
            $table->id();
            $table->json('servicio');
            $table->softDeletes();
        });

        try {
            DB::table('reservas_servicios')->insert([
                ['id' => 1, 'servicio' => json_encode(['id' => 42, 'nombre' => 'Servicio']), 'deleted_at' => null],
                ['id' => 2, 'servicio' => json_encode(['id' => 43]), 'deleted_at' => null],
                ['id' => 3, 'servicio' => json_encode(['id' => 42]), 'deleted_at' => now()],
            ]);

            $servicio = new Servicio;
            $servicio->id = 42;

            $this->assertSame([1], $servicio->reservas()->get()->modelKeys());
            $servicio->id = 99;
            $this->assertTrue($servicio->reservas()->get()->isEmpty());
        } finally {
            Schema::dropIfExists('reservas_servicios');
        }
    }
}
