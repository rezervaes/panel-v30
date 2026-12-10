<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('negocios_horarios', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('negocio_id')->constrained('negocios');
            #
            $table->enum('dia', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])->nullable();
            $table->date('fecha')->nullable();
            $table->boolean('bloqueo')->default(false);
            #
            $table->string('franja_inicio');
            $table->string('franja_final');
            #
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('negocios_horarios');
    }
};
