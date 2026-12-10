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
            $table->string('direccion');
            $table->string('slug')->unique();
            #
            $table->enum('estado', ['pendiente', 'aprobado', 'bloqueado'])->default('pendiente');
            $table->boolean('verificado')->default(false);
            #
            $table->string('icono')->nullable();
            $table->string('banner')->nullable();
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
        Schema::dropIfExists('negocios');
    }
};
