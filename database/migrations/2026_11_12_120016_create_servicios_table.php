<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('negocio_id')->constrained('negocios');
            #
            $table->string('nombre');
            $table->string('descripcion')->nullable();
            $table->string('detalles')->nullable();
            $table->string('icono')->nullable();
            #
            $table->integer('duracion')->default(0);
            $table->boolean('bloqueo_diario')->default(false);
            $table->decimal('precio_base', places:2, total:10)->default(0);
            $table->boolean('visible')->default(false);
            #
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('reservas_servicios', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('negocio_id')->constrained('negocios');
            $table->foreignId('empleado_id')->nullable()->constrained('empleados');
            #
            $table->json('servicio');
            $table->json('cliente');
            #
            $table->datetime('inicio');
            $table->datetime('final');
            #
            $table->enum('estado', ['pendiente', 'confirmado', 'cancelado', 'terminado'])->default('pendiente');
            #
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas_servicios');
        Schema::dropIfExists('servicios');
    }
};
