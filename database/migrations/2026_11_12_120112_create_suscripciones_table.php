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
        Schema::create('suscripciones', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('negocio_id')->constrained('negocios');
            #
            $table->string('nombre');
            $table->string('descripcion')->nullable();
            $table->string('icono')->nullable();
            $table->string('banner')->nullable();
            #
            $table->decimal('precio', places:2, total:10)->default(0);
            $table->enum('modalidad', ['semanal', 'mensual', 'trimestral', 'semestral', 'anual'])->default('mensual');
            $table->boolean('visible')->default(false);
            #
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('reservas_suscripciones', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('negocio_id')->constrained('negocios');
            #
            $table->json('cliente');
            $table->json('suscripcion');
            $table->boolean('estado')->default(false);
            $table->json('checkout');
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
        Schema::dropIfExists('reservas_suscripciones');
        Schema::dropIfExists('suscripciones');
    }
};
