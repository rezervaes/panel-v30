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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('negocio_id')->constrained('negocios');
            #
            $table->json('cliente');
            $table->string('referencia')->nullable();
            $table->decimal('monto', places: 2, total: 10)->default(0);
            $table->enum('estado', ['pendiente', 'pagado', 'fallido', 'reembolsado'])->default('pendiente');
            $table->boolean('contabilizado')->default(false);
            #
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('cuentas_cobro', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('usuario_id')->constrained('users');
            #
            $table->string('iban');
            $table->string('bic');
            $table->string('titular');
            $table->boolean('predeterminado')->default(false);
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
        Schema::dropIfExists('cuentas_cobro');
        Schema::dropIfExists('pagos');
    }
};
