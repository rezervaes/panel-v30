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
        Schema::create('negocios', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('usuario_id')->constrained('users');
            #
            $table->string('nombre');
            $table->string('slug');
            $table->string('direccion');
            $table->string('c_postal');
            $table->string('ciudad');
            $table->enum('categoria', ['peluqueria', 'hosteleria', 'hotel', 'taller', 'psicologia', 'otro'])->default('otro');
            #
            $table->string('icono')->nullable();
            $table->string('banner')->nullable();
            #
            $table->boolean('verificado')->default(false);
            #
            $table->timestamps();
        });

        Schema::create('negocios_horario', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('negocio_id')->constrained('negocios')->cascadeOnDelete();
            $table->enum('dia', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']);
            $table->time('inicio');
            $table->time('fin');
            $table->timestamps();
        });

        Schema::create('negocios_kyc', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('negocio_id')->constrained('negocios');
            #
            $table->json('didit_compilance');
            $table->enum('estado', ['pendiente','rechazado','revision','aprobado'])->default('pendiente');
            #
            $table->timestamps();
        });

        Schema::create('config_comisiones', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('usuario_id')->constrained('users');
            $table->foreignId('negocio_id')->constrained('negocios');
            #
            $table->decimal('pago_tarjeta_porcentaje', total: 10, places: 2)->default(0.75);
            $table->decimal('pago_tarjeta_fijo', total: 10, places: 2)->default(0.35);
            $table->decimal('pago_payer_porcentaje', total: 10, places: 2)->default(1);
            $table->decimal('pago_payer_fijo', total: 10, places: 2)->default(0.35);
            #
            $table->decimal('retirada', total: 10, places: 2)->default(1);
            #
            $table->timestamps();
        });

        Schema::create('rampas_salida', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('usuario_id')->constrained('users');
            #
            $table->json('datos');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rampas_salida');
        Schema::dropIfExists('config_comisiones');
        Schema::dropIfExists('negocios_kyc');
        Schema::dropIfExists('negocios_horario');
        Schema::dropIfExists('negocios');
    }
};
