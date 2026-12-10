<?php

namespace Tests\Feature;

use App\Models\Inscripciones\InscripcionProducto;
use App\Models\Suscripciones\Suscripcion;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProductoSuscripcionReservasTest extends TestCase
{
    public static function tipos(): array
    {
        return [
            'producto' => [InscripcionProducto::class, 'reservas_inscripciones', 'producto'],
            'suscripcion' => [Suscripcion::class, 'reservas_suscripciones', 'suscripcion'],
        ];
    }

    #[DataProvider('tipos')]
    public function test_reservas_are_filtered_by_json_id(string $model, string $tableName, string $field): void
    {
        Schema::create($tableName, function (Blueprint $table) use ($field) {
            $table->id();
            $table->json($field);
            $table->softDeletes();
        });

        try {
            DB::table($tableName)->insert([
                ['id' => 1, $field => json_encode(['id' => 42]), 'deleted_at' => null],
                ['id' => 2, $field => json_encode(['id' => 43]), 'deleted_at' => null],
                ['id' => 3, $field => json_encode(['id' => 42]), 'deleted_at' => now()],
            ]);

            $item = new $model;
            $item->id = 42;
            $this->assertSame([1], $item->reservas()->get()->modelKeys());

            $item->id = 99;
            $this->assertTrue($item->reservas()->get()->isEmpty());
        } finally {
            Schema::dropIfExists($tableName);
        }
    }
}
