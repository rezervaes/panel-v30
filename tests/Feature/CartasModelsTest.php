<?php

namespace Tests\Feature;

use App\Models\Cartas\ArticuloPregunta;
use App\Models\Cartas\Carta;
use App\Models\Cartas\CartaArticulo;
use App\Models\Cartas\CartaCategoria;
use App\Models\Cartas\Pedido;
use App\Models\Cartas\Pregunta;
use App\Models\Cartas\PreguntaOpcion;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class CartasModelsTest extends TestCase
{
    public function test_models_save_and_load_using_the_new_migration(): void
    {
        Schema::create('negocios', function (Blueprint $table) {
            $table->id();
            $table->softDeletes();
        });
        $migration = require database_path('migrations/2026_11_19_190644_create_cartas_table.php');
        $migration->up();

        try {
            DB::table('negocios')->insert(['id' => 1]);
            $carta = Carta::create(['negocio_id' => 1, 'nombre' => 'Carta', 'visible' => true]);
            $categoria = CartaCategoria::create(['negocio_id' => 1, 'nombre' => 'Postres']);
            $articulo = CartaArticulo::create(['categoria_id' => $categoria->id, 'nombre' => 'Tarta', 'descripcion' => 'Chocolate', 'precio' => 5.5, 'visible' => true]);
            $pregunta = Pregunta::create(['carta_id' => $carta->id, 'label' => 'Extras', 'descripcion' => 'Elige extras', 'min_sel' => '1', 'max_sel' => '2']);
            $opcion = PreguntaOpcion::create(['pregunta_id' => $pregunta->id, 'label' => 'Nata', 'precio' => 1, 'visible' => true]);
            $articulo->preguntas()->attach($pregunta->id);
            $relacion = $articulo->preguntas()->firstOrFail();
            $pedido = Pedido::create(['negocio_id' => 1, 'cliente' => ['nombre' => 'Ana'], 'pedido' => ['articulos' => [$articulo->uuid]], 'total' => 6.5, 'fecha_recogida' => '2026-11-21 21:00:00']);

            $this->assertSame($categoria->id, $articulo->categoria->id);
            $this->assertSame($articulo->id, $categoria->articulos()->firstOrFail()->id);
            $this->assertSame($pregunta->id, $carta->preguntas()->firstOrFail()->id);
            $this->assertSame($carta->id, $pregunta->carta->id);
            $this->assertSame($opcion->id, $pregunta->opciones()->firstOrFail()->id);
            $this->assertSame($pregunta->id, $opcion->pregunta->id);
            $this->assertSame($articulo->id, $pregunta->articulos()->firstOrFail()->id);
            $this->assertInstanceOf(ArticuloPregunta::class, $relacion->pivot);
            $this->assertSame($articulo->id, $relacion->pivot->articulo->id);
            $this->assertSame($pregunta->id, $relacion->pivot->pregunta->id);
            $this->assertTrue($carta->fresh()->visible);
            $this->assertTrue($articulo->fresh()->visible);
            $this->assertTrue($opcion->fresh()->visible);
            $this->assertSame('5.50', $articulo->fresh()->precio);
            $this->assertSame('1.00', $opcion->fresh()->precio);
            $this->assertSame(1, $pregunta->fresh()->min_sel);
            $this->assertSame(2, $pregunta->fresh()->max_sel);
            $this->assertSame(['nombre' => 'Ana'], $pedido->fresh()->cliente);
            $this->assertSame(['articulos' => [$articulo->uuid]], $pedido->fresh()->pedido);
            $this->assertSame('6.50', $pedido->fresh()->total);
            $this->assertSame('pendiente', $pedido->fresh()->estado);
            $this->assertSame('2026-11-21 21:00:00', $pedido->fresh()->fecha_recogida->format('Y-m-d H:i:s'));
            foreach ([$carta, $categoria, $pedido] as $model) {
                $this->assertSame(1, $model->negocio->id);
            }
            foreach ([$carta, $categoria, $articulo, $pregunta, $opcion, $pedido, $relacion->pivot] as $model) {
                $this->assertTrue(Str::isUuid($model->uuid));
                $this->assertSame('uuid', $model->getRouteKeyName());
            }
            $articulo->delete();
            $this->assertDatabaseCount('articulo_preguntas', 0);
            $this->assertDatabaseCount('preguntas', 1);
        } finally {
            $migration->down();
            Schema::dropIfExists('negocios');
        }
    }
}
