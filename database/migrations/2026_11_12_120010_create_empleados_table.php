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
        Schema::create('empleados', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('negocio_id')->constrained('negocios');
            #
            $table->string('nombre');
            $table->string('apellido');
            $table->string('email');
            $table->string('password');
            #
            $table->string('avatar')->nullable();
            $table->boolean('activo')->nullable()->default(false);
            $table->enum('rol', ['empleado', 'gestor', 'administrador'])->default('empleado');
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
        Schema::dropIfExists('empleados');
    }
};
