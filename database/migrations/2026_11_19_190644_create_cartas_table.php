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
        Schema::create('cartas', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('negocio_id')->constrained('negocios')->cascadeOnDelete();
            $table->string('nombre');
            $table->boolean('visible')->default(false);
            $table->timestamps();
        });

        Schema::create('carta_categoria', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('carta_id')->constrained('cartas')->cascadeOnDelete();
            $table->string('nombre');
            $table->timestamps();
        });

        Schema::create('carta_articulo', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('categoria_id')->constrained('carta_categoria')->cascadeOnDelete();
            $table->string('nombre');
            $table->string('descripcion');
            $table->string('icono')->nullable();
            $table->decimal('precio', 10, 2)->default(0);
            $table->boolean('visible')->default(false);
            $table->timestamps();
        });

        Schema::create('preguntas', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('carta_id')->constrained('cartas')->cascadeOnDelete();
            $table->string('label');
            $table->string('descripcion');
            $table->string('icono')->nullable();
            $table->integer('min_sel')->default(0);
            $table->integer('max_sel')->default(0);
            $table->timestamps();
        });

        Schema::create('articulo_preguntas', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('pregunta_id')->constrained('preguntas')->cascadeOnDelete();
            $table->foreignId('articulo_id')->constrained('carta_articulo')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('preguntas_opciones', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('pregunta_id')->constrained('preguntas')->cascadeOnDelete();
            $table->string('label');
            $table->string('icono')->nullable();
            $table->decimal('precio', 10, 2)->default(0);
            $table->boolean('visible')->default(false);
            $table->timestamps();
        });

        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->uuid()->unique();
            $table->foreignId('negocio_id')->constrained('negocios');
            $table->jsonb('cliente');
            $table->jsonb('pedido');
            $table->enum('estado', ['pendiente', 'en cocina', 'preparado', 'entregado', 'cancelado'])->default('pendiente');
            $table->decimal('total', 10, 2)->default(0);
            $table->dateTime('fecha_recogida')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
        Schema::dropIfExists('preguntas_opciones');
        Schema::dropIfExists('articulo_preguntas');
        Schema::dropIfExists('preguntas');
        Schema::dropIfExists('carta_articulo');
        Schema::dropIfExists('carta_categoria');
        Schema::dropIfExists('cartas');
    }
};
