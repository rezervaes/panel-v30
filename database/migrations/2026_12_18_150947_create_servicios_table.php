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
            $table->string('descripcion');
            $table->decimal('precio', places: 2, total: 10)->default(0);
            $table->integer('duracion')->default(10);
            #
            $table->string('icono')->nullable();
            $table->string('banner')->nullable();
            #
            $table->boolean('verificado')->default(false);
            #
            $table->timestamps();
        });

        Schema::create('ser_config', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            #
            $table->foreignId('servicio_id')->constrained('servicios');
            $table->boolean('visible')->default(false);
            $table->boolean('unitario')->default(false);
            #
            $table->timestamps();
        });

        Schema::create('ser_reservas', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            #
            $table->foreignId('negocio_id')->constrained('negocios');
            $table->enum('estado', ['confirmado','pendiente','cancelado','terminado'])->default('pendiente');
            $table->json('cliente')->nullable();
            $table->json('servicio')->nullable();
            #
            $table->timestamp('inicio');
            $table->timestamp('fin');
            $table->decimal('monto', places:2, total:10)->default(0);
            #
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ser_reservas');
        Schema::dropIfExists('ser_config');
        Schema::dropIfExists('servicios');
    }
};
