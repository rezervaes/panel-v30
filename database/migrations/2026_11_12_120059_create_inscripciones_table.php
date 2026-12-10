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
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('negocio_id')->constrained('negocios');
            #
            $table->string('nombre');
            $table->string('descripcion')->nullable();
            $table->string('icono')->nullable();
            $table->string('banner')->nullable();
            #
            $table->boolean('activo')->default(false);
            #
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('inscripciones_productos', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('inscripcion_id')->constrained('inscripciones');
            #
            $table->string('nombre');
            $table->string('descripcion')->nullable();
            $table->string('icono')->nullable();
            #
            $table->boolean('activo')->default(false);
            $table->decimal('precio', places:2, total:10)->default(0);
            #
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('reservas_inscripciones', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('negocio_id')->constrained('negocios');
            #
            $table->json('inscripcion');
            $table->json('producto');
            $table->json('cliente');
            $table->json('checkout')->nullable();
            #
            $table->boolean('estado')->default(false);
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
        Schema::dropIfExists('reservas_inscripciones');
        Schema::dropIfExists('inscripciones_productos');
        Schema::dropIfExists('inscripciones');
    }
};
