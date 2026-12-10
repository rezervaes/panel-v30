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
            $table->foreignId('negocio_id')->constrained('negocios')->cascadeOnDelete();
            #
            $table->string('nombre');
            $table->string('descripcion')->nullable();
            $table->string('banner')->nullable();
            #
            $table->boolean('visible')->default(true);
            $table->datetime('fecha');
            $table->string('ciudad');
            $table->string('direccion');
            #
            $table->boolean('pago_online')->default(true);
            $table->boolean('pago_manual')->default(false);
            $table->timestamps();
        });

        Schema::create('eventos_entradas', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            #
            $table->string('slug')->unique();
            $table->string('nombre');
            $table->string('descripcion')->nullable();
            $table->decimal('precio', 10, 2)->default(0);
            $table->string('icono')->nullable();
            $table->string('banner')->nullable();
            #
            $table->boolean('visible')->default(false);
            $table->boolean('stockable')->default(true);
            $table->integer('stock')->default(0);
            #
            $table->integer('max_compra')->default(0);
            $table->timestamps();
        });

        Schema::create('eventos_toppings', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->foreignId('entrada_id')->constrained('eventos_entradas')->cascadeOnDelete();
            #
            $table->string('nombre');
            $table->string('descripcion')->nullable();
            $table->decimal('precio', 10, 2)->default(0);
            $table->string('icono')->nullable();
            $table->string('banner')->nullable();
            #
            $table->boolean('visible')->default(false);
            $table->boolean('stockable')->default(true);
            $table->integer('stock')->default(0);
            #
            $table->integer('max_compra')->default(0);
            $table->timestamps();
        });

        Schema::create('eventos_reservas', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->string('codigo')->unique();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            #
            $table->json('cliente');
            $table->json('pedido');
            $table->json('checkout');
            #
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eventos_reservas');
        Schema::dropIfExists('eventos_toppings');
        Schema::dropIfExists('eventos_entradas');
        Schema::dropIfExists('eventos');
    }
};
