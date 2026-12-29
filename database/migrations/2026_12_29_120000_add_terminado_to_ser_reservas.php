<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->estados(['confirmado', 'pendiente', 'cancelado', 'terminado']);
    }

    public function down(): void
    {
        if (DB::table('ser_reservas')->where('estado', 'terminado')->exists()) {
            throw new RuntimeException('Hay reservas con estado terminado. Reasigna su estado antes de revertir la migración.');
        }

        $this->estados(['confirmado', 'pendiente', 'cancelado']);
    }

    private function estados(array $estados): void
    {
        if (DB::getDriverName() === 'pgsql') {
            $lista = implode("', '", $estados);
            DB::statement("ALTER TABLE ser_reservas
                DROP CONSTRAINT IF EXISTS ser_reservas_estado_check,
                ADD CONSTRAINT ser_reservas_estado_check CHECK (estado IN ('$lista'))");

            return;
        }

        Schema::table('ser_reservas', function (Blueprint $table) use ($estados) {
            $table->enum('estado', $estados)->default('pendiente')->change();
        });
    }
};
