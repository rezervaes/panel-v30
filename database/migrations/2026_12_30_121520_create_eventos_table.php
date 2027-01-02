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
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('negocio_id')->constrained('negocios');
            #
            $table->string('nombre');
            $table->string('descripcion');
            $table->string('lugar');
            $table->timestamp('fecha');
            #
            $table->string('banner')->nullable();
            $table->string('icono')->nullable();
            #
            $table->boolean('estado')->default(false);
            $table->timestamps();
        });

        Schema::create('eventos_entradas', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('evento_id')->constrained('eventos');
            #
            $table->string('nombre');
            $table->string('descripcion')->nullable();
            $table->decimal('precio', places: 2, total: 10)->default(0);
            #
            $table->boolean('stockable')->default(false);
            $table->integer('stock')->default(0);
            #
            $table->string('banner')->nullable();
            $table->string('icono')->nullable();
            #
            $table->boolean('visible')->default(false);
            $table->timestamps();
        });

        Schema::create('eve_reservas', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('evento_id')->constrained('eventos');
            #
            $table->json('cliente');
            $table->json('pedido');
            $table->boolean('validado')->default(false);
            $table->boolean('estado')->default(false);
            #
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eve_reservas');
        Schema::dropIfExists('eventos_entradas');
        Schema::dropIfExists('eventos');
    }
};
