<?php

namespace Tests\Feature;

use App\Models\Cartas\Carta;
use App\Models\Cartas\CartaArticulo;
use App\Models\Cartas\CartaCategoria;
use App\Models\Cartas\Pregunta;
use App\Models\Cartas\PreguntaOpcion;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CartasApiTest extends TestCase
{
    private const NEGOCIO = '6bf4efc6-3876-4b4d-9bb9-e980b387944e';

    private const PRODUCTO = '428e09c2-053e-470a-a52a-acdf4007e445';

    private const GRUPO = '28fcf7d4-230a-4257-8325-ac525bad6cdf';

    private const CARTA = '4adf38ec-cac6-40be-8e18-45475f8bd793';

    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('negocios', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->unsignedBigInteger('usuario_id');
            $table->softDeletes();
        });
        $migration = require database_path('migrations/2026_11_19_190644_create_cartas_table.php');
        $migration->up();
        DB::table('negocios')->insert(['id' => 1, 'uuid' => self::NEGOCIO, 'usuario_id' => 1]);
        Carta::create(['uuid' => self::CARTA, 'negocio_id' => 1, 'nombre' => 'Carta base']);
        $categoria = CartaCategoria::create(['uuid' => self::GRUPO, 'carta_id' => 1, 'nombre' => 'Base']);
        CartaArticulo::create(['uuid' => self::PRODUCTO, 'categoria_id' => $categoria->id, 'nombre' => 'Base', 'descripcion' => 'Base']);
        Pregunta::create(['uuid' => self::GRUPO, 'carta_id' => 1, 'label' => 'Extras', 'descripcion' => 'Extras']);
        $user = new User;
        $user->id = 1;
        $this->actingAs($user);
    }

    public function test_multiple_owned_questions_can_be_added_without_duplicates(): void
    {
        $segunda = Pregunta::create(['carta_id' => 1, 'label' => 'Otra', 'descripcion' => 'Otra']);
        $payload = ['articulo_id' => self::PRODUCTO, 'preguntas' => [self::GRUPO, $segunda->uuid]];
        $url = route('api.carta.articulo-pregunta.store');
        $this->postJson($url, $payload)->assertOk();
        $this->postJson($url, $payload)->assertOk();
        $this->assertDatabaseCount('articulo_preguntas', 2);
        $this->postJson($url, ['articulo_id' => self::PRODUCTO, 'preguntas' => []])->assertUnprocessable();
    }

    public function test_questions_and_articles_from_other_users_cannot_be_associated(): void
    {
        DB::table('negocios')->insert(['id' => 2, 'uuid' => (string) Str::uuid(), 'usuario_id' => 2]);
        $carta = Carta::create(['negocio_id' => 2, 'nombre' => 'Ajena']);
        $pregunta = Pregunta::create(['carta_id' => $carta->id, 'label' => 'Ajena', 'descripcion' => 'Ajena']);
        $categoria = CartaCategoria::create(['carta_id' => $carta->id, 'nombre' => 'Ajena']);
        $articulo = CartaArticulo::create(['categoria_id' => $categoria->id, 'nombre' => 'Ajeno', 'descripcion' => 'Ajeno']);
        $url = route('api.carta.articulo-pregunta.store');
        $this->postJson($url, ['articulo_id' => self::PRODUCTO, 'preguntas' => [self::GRUPO, $pregunta->uuid]])->assertForbidden();
        $this->postJson($url, ['articulo_id' => $articulo->uuid, 'preguntas' => [self::GRUPO]])->assertNotFound();
        $this->assertDatabaseCount('articulo_preguntas', 0);
    }

    public function test_option_can_be_created_for_the_current_question_with_an_icon(): void
    {
        Storage::fake();
        $this->post(route('api.carta.pregunta-opcion.store'), [
            'pregunta_id' => self::GRUPO,
            'label' => 'Queso extra',
            'precio' => '1.50',
            'visible' => '0',
            'icono' => UploadedFile::fake()->image('queso.png'),
        ], ['Accept' => 'application/json'])->assertOk()->assertJson(['msg' => 'Creado']);
        $opcion = PreguntaOpcion::firstOrFail();
        $this->assertSame(self::GRUPO, $opcion->pregunta->uuid);
        $this->assertSame('Queso extra', $opcion->label);
        $this->assertSame('1.50', $opcion->precio);
        $this->assertFalse($opcion->visible);
        Storage::assertExists($opcion->icono);
    }

    public function test_option_creation_rejects_invalid_files_and_other_users_questions(): void
    {
        Storage::fake();
        $payload = ['pregunta_id' => self::GRUPO, 'label' => 'Extra'];
        $this->post(route('api.carta.pregunta-opcion.store'), $payload + [
            'icono' => UploadedFile::fake()->create('documento.txt', 1, 'text/plain'),
        ], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('icono');
        DB::table('negocios')->where('id', 1)->update(['usuario_id' => 2]);
        $this->postJson(route('api.carta.pregunta-opcion.store'), $payload)->assertNotFound();
        $this->assertDatabaseCount('preguntas_opciones', 0);
        $this->assertSame([], Storage::allFiles());
    }

    public function test_multiple_options_are_created_for_an_existing_question(): void
    {
        Storage::fake();
        $this->post(route('api.carta.pregunta-opcion.store'), [
            'pregunta_id' => self::GRUPO,
            'opciones' => [
                0 => ['label' => 'Queso', 'precio' => '1.50', 'visible' => '1', 'icono' => UploadedFile::fake()->image('queso.png')],
                4 => ['label' => 'Sin extras', 'precio' => '0', 'visible' => '0'],
            ],
        ], ['Accept' => 'application/json'])->assertOk();
        $opciones = Pregunta::whereUuid(self::GRUPO)->firstOrFail()->opciones()->orderBy('id')->get();
        $this->assertCount(2, $opciones);
        $this->assertSame('1.50', $opciones[0]->precio);
        $this->assertTrue($opciones[0]->visible);
        $this->assertFalse($opciones[1]->visible);
        Storage::assertExists($opciones[0]->icono);
    }

    public function test_batch_option_validation_and_rollback_preserve_existing_options(): void
    {
        Storage::fake();
        $pregunta = Pregunta::whereUuid(self::GRUPO)->firstOrFail();
        $existente = $pregunta->opciones()->create(['label' => 'Existente']);
        $url = route('api.carta.pregunta-opcion.store');
        foreach ([[], [['label' => 'Valida'], ['label' => '']], array_fill(0, 21, ['label' => 'Extra'])] as $opciones) {
            $this->postJson($url, ['pregunta_id' => self::GRUPO, 'opciones' => $opciones])->assertUnprocessable();
        }
        $guardadas = 0;
        PreguntaOpcion::creating(function () use (&$guardadas) {
            if (++$guardadas === 2) {
                throw new \RuntimeException('Fallo en la segunda opción');
            }
        });
        try {
            $this->post($url, [
                'pregunta_id' => self::GRUPO,
                'opciones' => [
                    ['label' => 'Primera', 'icono' => UploadedFile::fake()->image('uno.png')],
                    ['label' => 'Segunda', 'icono' => UploadedFile::fake()->image('dos.png')],
                ],
            ], ['Accept' => 'application/json'])->assertStatus(500);
            $this->assertDatabaseCount('preguntas_opciones', 1);
            $this->assertDatabaseHas('preguntas_opciones', ['id' => $existente->id, 'label' => 'Existente']);
            $this->assertSame([], Storage::allFiles());
        } finally {
            PreguntaOpcion::flushEventListeners();
        }
    }

    public function test_category_page_lists_its_articles_and_can_create_an_article_with_an_icon(): void
    {
        $this->withoutVite();
        Storage::fake();
        $categoria = CartaCategoria::firstOrFail();
        $this->get(route('single.carta.categoria', $categoria))->assertOk()
            ->assertSee('Editar categoría')->assertSee('Añadir artículo')
            ->assertSee('Base')->assertSee(route('single.carta.articulo', self::PRODUCTO), false);
        $this->putJson(route('api.carta.categoria.update', $categoria), ['nombre' => 'Entrantes'])->assertOk();
        $this->assertSame('Entrantes', $categoria->fresh()->nombre);
        $this->post(route('api.carta.articulo.store'), [
            'categoria_id' => $categoria->uuid,
            'nombre' => 'Croquetas', 'descripcion' => 'Caseras', 'precio' => '8.50', 'visible' => '1',
            'icono' => UploadedFile::fake()->image('croquetas.png'),
        ], ['Accept' => 'application/json'])->assertOk();
        $articulo = CartaArticulo::where('nombre', 'Croquetas')->firstOrFail();
        $this->assertSame($categoria->id, $articulo->categoria_id);
        Storage::assertExists($articulo->icono);
        $this->get(route('single.carta.categoria', $categoria))->assertOk()->assertSee('Croquetas')->assertSee('8,50 EUR');
    }

    public function test_category_page_and_writes_are_restricted_to_the_owner(): void
    {
        $categoria = CartaCategoria::firstOrFail();
        DB::table('negocios')->where('id', 1)->update(['usuario_id' => 2]);
        $this->get(route('single.carta.categoria', $categoria))->assertForbidden();
        $this->putJson(route('api.carta.categoria.update', $categoria), ['nombre' => 'Cambio'])->assertForbidden();
        $this->postJson(route('api.carta.articulo.store'), [
            'categoria_id' => $categoria->uuid, 'nombre' => 'Ajeno', 'descripcion' => 'Ajeno',
        ])->assertNotFound();
        $this->assertSame('Base', $categoria->fresh()->nombre);
        $this->assertDatabaseMissing('carta_articulo', ['nombre' => 'Ajeno']);
    }

    public function test_option_details_and_edit_support_icons_and_preserve_them_when_omitted(): void
    {
        Storage::fake();
        $pregunta = Pregunta::whereUuid(self::GRUPO)->firstOrFail();
        $opcion = $pregunta->opciones()->create(['label' => 'Antes', 'precio' => 1, 'visible' => true, 'icono' => 'anterior.png']);
        $this->getJson(route('api.carta.pregunta-opcion.show', $opcion))->assertOk()
            ->assertJson(['uuid' => $opcion->uuid, 'label' => 'Antes', 'precio' => '1.00', 'visible' => true]);
        $this->post(route('api.carta.pregunta-opcion.update', $opcion), [
            '_method' => 'PUT', 'label' => 'Después', 'precio' => '2.50', 'visible' => '0',
        ], ['Accept' => 'application/json'])->assertOk();
        $this->assertSame('anterior.png', $opcion->fresh()->icono);
        $this->assertSame('Después', $opcion->fresh()->label);
        $this->assertFalse($opcion->fresh()->visible);
        $this->post(route('api.carta.pregunta-opcion.update', $opcion), [
            '_method' => 'PUT', 'icono' => UploadedFile::fake()->image('nuevo.png'),
        ], ['Accept' => 'application/json'])->assertOk();
        Storage::assertExists($opcion->fresh()->icono);
        $this->assertNotSame('anterior.png', $opcion->fresh()->icono);
        DB::table('negocios')->where('id', 1)->update(['usuario_id' => 2]);
        $this->getJson(route('api.carta.pregunta-opcion.show', $opcion))->assertForbidden();
        $this->putJson(route('api.carta.pregunta-opcion.update', $opcion), ['label' => 'Ajeno'])->assertForbidden();
        $this->assertSame('Después', $opcion->fresh()->label);
    }

    public function test_question_page_renders_the_option_ajax_editor(): void
    {
        $this->withoutVite();
        $pregunta = Pregunta::whereUuid(self::GRUPO)->firstOrFail();
        $opcion = $pregunta->opciones()->create(['label' => 'Opción editable']);
        $this->get(route('single.carta.pregunta', $pregunta))->assertOk()
            ->assertSee('data-detalle="'.$opcion->uuid.'"', false)
            ->assertSee('id="modal_editar_opcion"', false)
            ->assertSee('id="editar_opcion"', false)
            ->assertSee('DetalleRequest.create', false);
    }

    public function test_detaching_a_question_preserves_it_and_its_options_then_deletion_cascades(): void
    {
        $pregunta = Pregunta::whereUuid(self::GRUPO)->firstOrFail();
        $articulo = CartaArticulo::whereUuid(self::PRODUCTO)->firstOrFail();
        $opcion = $pregunta->opciones()->create(['label' => 'Extra']);
        $articulo->preguntas()->attach($pregunta->id);
        $pivot = $articulo->preguntas()->firstOrFail()->pivot;
        $this->deleteJson(route('api.carta.articulo-pregunta.destroy', $pivot))->assertOk();
        $this->assertDatabaseCount('articulo_preguntas', 0);
        $this->assertDatabaseHas('preguntas', ['id' => $pregunta->id]);
        $this->assertDatabaseHas('preguntas_opciones', ['id' => $opcion->id]);
        $articulo->preguntas()->attach($pregunta->id);
        $this->deleteJson(route('api.carta.pregunta.destroy', $pregunta))->assertOk();
        $this->assertDatabaseMissing('preguntas', ['id' => $pregunta->id]);
        $this->assertDatabaseMissing('preguntas_opciones', ['id' => $opcion->id]);
        $this->assertDatabaseCount('articulo_preguntas', 0);
        $this->assertDatabaseHas('carta_articulo', ['id' => $articulo->id]);
    }

    public function test_deleting_an_option_preserves_its_question_and_other_options(): void
    {
        $pregunta = Pregunta::whereUuid(self::GRUPO)->firstOrFail();
        $opcion = $pregunta->opciones()->create(['label' => 'Eliminar']);
        $otra = $pregunta->opciones()->create(['label' => 'Conservar']);
        $this->deleteJson(route('api.carta.pregunta-opcion.destroy', $opcion))->assertOk();
        $this->assertDatabaseMissing('preguntas_opciones', ['id' => $opcion->id]);
        $this->assertDatabaseHas('preguntas_opciones', ['id' => $otra->id]);
        $this->assertDatabaseHas('preguntas', ['id' => $pregunta->id]);
    }

    public function test_deletion_requires_ownership_for_questions_options_and_associations(): void
    {
        $pregunta = Pregunta::whereUuid(self::GRUPO)->firstOrFail();
        $opcion = $pregunta->opciones()->create(['label' => 'Extra']);
        $articulo = CartaArticulo::whereUuid(self::PRODUCTO)->firstOrFail();
        $articulo->preguntas()->attach($pregunta->id);
        $pivot = $articulo->preguntas()->firstOrFail()->pivot;
        DB::table('negocios')->where('id', 1)->update(['usuario_id' => 2]);
        foreach (['pregunta' => $pregunta, 'pregunta-opcion' => $opcion, 'articulo-pregunta' => $pivot] as $resource => $model) {
            $this->deleteJson(route('api.carta.'.$resource.'.destroy', $model))->assertForbidden();
        }
        $this->assertDatabaseCount('preguntas', 1);
        $this->assertDatabaseCount('preguntas_opciones', 1);
        $this->assertDatabaseCount('articulo_preguntas', 1);
    }

    public function test_all_menu_modals_render_with_valid_methods_unique_ids_and_correct_article_fields(): void
    {
        $this->withoutVite();
        foreach ([
            'single.carta' => Carta::firstOrFail(),
            'single.carta.categoria' => CartaCategoria::firstOrFail(),
            'single.carta.articulo' => CartaArticulo::firstOrFail(),
            'single.carta.pregunta' => Pregunta::firstOrFail(),
        ] as $route => $model) {
            $response = $this->get(route($route, $model))->assertOk();
            $response->assertDontSee('method="PUT"', false)->assertDontSee('producto de inscripción');
            $dom = new \DOMDocument;
            @$dom->loadHTML($response->getContent());
            $xpath = new \DOMXPath($dom);
            $ids = [];
            foreach ($xpath->query('//form//*[@id]') as $node) {
                $id = $node->getAttribute('id');
                $this->assertNotContains($id, $ids, 'ID repetido en '.$route.': '.$id);
                $ids[] = $id;
            }
            if ($route === 'single.carta.articulo') {
                $this->assertSame(1, $xpath->query('//form[@id="editar_articulo"]//*[@name="nombre"]')->length);
                $this->assertSame(1, $xpath->query('//form[@id="editar_articulo"]//*[@name="precio"]')->length);
                $this->assertSame(0, $xpath->query('//form[@id="editar_articulo"]//*[@name="min_sel" or @name="max_sel" or @name="label"]')->length);
            }
        }
    }

    public function test_article_and_question_edits_accept_uploads_and_preserve_existing_icons(): void
    {
        Storage::fake();
        foreach ([
            'articulo' => CartaArticulo::firstOrFail(),
            'pregunta' => Pregunta::firstOrFail(),
        ] as $resource => $model) {
            $url = route('api.carta.'.$resource.'.update', $model);
            $this->post($url, ['_method' => 'PUT', 'icono' => UploadedFile::fake()->image('icono.png')], ['Accept' => 'application/json'])->assertOk();
            $icono = $model->fresh()->icono;
            Storage::assertExists($icono);
            $payload = $resource === 'articulo'
                ? ['nombre' => 'Editado', 'precio' => '12.50', 'visible' => '0']
                : ['label' => 'Editada', 'min_sel' => 1, 'max_sel' => 2];
            $this->post($url, ['_method' => 'PUT', 'icono' => null] + $payload, ['Accept' => 'application/json'])->assertOk();
            $this->assertSame($icono, $model->fresh()->icono);
            foreach ($payload as $key => $value) {
                $this->assertEquals($value, $model->fresh()->{$key});
            }
        }
    }

    private function preguntaPayload(array $extra = []): array
    {
        return array_replace([
            'carta_id' => self::CARTA,
            'label' => 'Elige acompañamiento',
            'descripcion' => 'Opciones disponibles',
        ], $extra);
    }

    public function test_question_creates_nested_options_and_stores_uploaded_icons(): void
    {
        Storage::fake();
        $payload = $this->preguntaPayload([
            'icono' => UploadedFile::fake()->image('pregunta.png'),
            'opciones' => [
                0 => ['label' => 'Patatas', 'precio' => '2.50', 'visible' => '1', 'icono' => UploadedFile::fake()->image('patatas.png')],
                3 => ['label' => 'Ensalada', 'precio' => '0.00', 'visible' => '0'],
                8 => ['label' => 'Sin acompañamiento'],
            ],
        ]);
        $this->post(route('api.carta.pregunta.store'), $payload, ['Accept' => 'application/json'])
            ->assertOk()->assertJson(['msg' => 'Creado']);

        $pregunta = Pregunta::where('label', $payload['label'])->firstOrFail();
        $opciones = $pregunta->opciones()->orderBy('id')->get();
        $this->assertCount(3, $opciones);
        $this->assertSame('2.50', $opciones[0]->precio);
        $this->assertTrue($opciones[0]->visible);
        $this->assertFalse($opciones[1]->visible);
        $this->assertFalse($opciones[2]->visible);
        $this->assertSame('0.00', $opciones[2]->precio);
        Storage::assertExists($pregunta->icono);
        Storage::assertExists($opciones[0]->icono);
        $this->assertNull($opciones[1]->icono);
    }

    public function test_invalid_nested_options_do_not_create_a_question(): void
    {
        $before = Pregunta::count();
        foreach ([
            [['label' => '']],
            [['label' => 'Extra', 'precio' => -1]],
            [['label' => 'Extra', 'visible' => 'incorrecto']],
            [['label' => 'Extra', 'pregunta_id' => 1]],
            [['label' => 'Extra', 'icono' => UploadedFile::fake()->create('documento.txt', 1, 'text/plain')]],
            array_fill(0, 21, ['label' => 'Extra']),
        ] as $opciones) {
            $this->post(route('api.carta.pregunta.store'), $this->preguntaPayload(['opciones' => $opciones]), ['Accept' => 'application/json'])
                ->assertUnprocessable();
        }
        $this->assertSame($before, Pregunta::count());
        $this->assertDatabaseCount('preguntas_opciones', 0);
    }

    public function test_question_and_files_are_rolled_back_when_an_option_cannot_be_saved(): void
    {
        Storage::fake();
        $before = Pregunta::count();
        PreguntaOpcion::creating(function () {
            throw new \RuntimeException('Error de prueba');
        });
        try {
            $this->post(route('api.carta.pregunta.store'), $this->preguntaPayload([
                'icono' => UploadedFile::fake()->image('pregunta.png'),
                'opciones' => [['label' => 'Extra', 'icono' => UploadedFile::fake()->image('opcion.png')]],
            ]), ['Accept' => 'application/json'])->assertStatus(500);
            $this->assertSame($before, Pregunta::count());
            $this->assertDatabaseCount('preguntas_opciones', 0);
            $this->assertSame([], Storage::allFiles('cartas/preguntas'));
        } finally {
            PreguntaOpcion::flushEventListeners();
        }
    }

    public static function recursos(): array
    {
        return [
            'carta' => ['carta', 'carta', 'cartas', ['negocio_id' => self::NEGOCIO, 'nombre' => 'Carta principal'], ['negocio_id' => self::NEGOCIO, 'nombre' => 'Carta de verano', 'visible' => true]],
            'categoria' => ['carta.categoria', 'categoria', 'carta_categoria', ['carta_id' => self::CARTA, 'nombre' => 'Entrantes'], ['carta_id' => self::CARTA, 'nombre' => 'Postres']],
            'articulo' => ['carta.articulo', 'articulo', 'carta_articulo', ['categoria_id' => self::GRUPO, 'nombre' => 'Tarta', 'descripcion' => 'Chocolate', 'precio' => 5], ['categoria_id' => self::GRUPO, 'nombre' => 'Tarta grande', 'visible' => true]],
            'pregunta' => ['carta.pregunta', 'pregunta', 'preguntas', ['carta_id' => self::CARTA, 'label' => 'Extras', 'descripcion' => 'Elige'], ['carta_id' => self::CARTA, 'min_sel' => 1, 'max_sel' => 3]],
            'opcion' => ['carta.pregunta-opcion', 'opcion', 'preguntas_opciones', ['pregunta_id' => self::GRUPO, 'label' => 'Nata', 'precio' => 1], ['pregunta_id' => self::GRUPO, 'precio' => 2, 'visible' => true]],
            'articulo pregunta' => ['carta.articulo-pregunta', 'articuloPregunta', 'articulo_preguntas', ['articulo_id' => self::PRODUCTO, 'pregunta_id' => self::GRUPO], ['articulo_id' => self::PRODUCTO, 'pregunta_id' => self::GRUPO]],
            'pedido' => ['pedido', 'pedido', 'pedidos', ['negocio_id' => self::NEGOCIO, 'cliente' => ['nombre' => 'Ana'], 'pedido' => ['articulos' => []], 'total' => 12.5], ['negocio_id' => self::NEGOCIO, 'estado' => 'cancelado', 'fecha_recogida' => '2026-11-21 21:00:00']],
        ];
    }

    #[DataProvider('recursos')]
    public function test_crud(string $resource, string $parameter, string $table, array $create, array $update): void
    {
        $this->postJson(route('api.'.$resource.'.store'), [])->assertUnprocessable();
        foreach ($create as $key => $value) {
            if (str_ends_with($key, '_id')) {
                $this->postJson(route('api.'.$resource.'.store'), array_replace($create, [$key => '00000000-0000-4000-8000-000000000000']))->assertUnprocessable()->assertJsonValidationErrors($key);
            }
        }
        $this->postJson(route('api.'.$resource.'.store'), $create)->assertOk()->assertJson(['msg' => 'Creado']);
        $record = DB::table($table)->orderByDesc('id')->first();
        $parameters = [$parameter => $record->uuid];
        $this->getJson(route('api.'.$resource.'.index'))->assertOk()->assertJsonStructure(['data', 'total']);
        $this->getJson(route('api.'.$resource.'.show', $parameters))->assertOk()->assertJson(['uuid' => $record->uuid]);
        $this->putJson(route('api.'.$resource.'.update', $parameters), $update)->assertOk()->assertJson(['msg' => 'Actualizado']);

        foreach ($update as $key => $value) {
            if (str_ends_with($key, '_id')) {
                $this->assertSame(1, (int) DB::table($table)->where('id', $record->id)->value($key));
            } elseif ($key !== 'fecha_recogida') {
                $this->assertEquals($value, DB::table($table)->where('id', $record->id)->value($key));
            }
        }

        $this->deleteJson(route('api.'.$resource.'.destroy', $parameters))->assertOk()->assertJson(['msg' => 'Eliminado']);
        $this->assertDatabaseMissing($table, ['id' => $record->id]);
        $this->getJson(route('api.'.$resource.'.show', $parameters))->assertNotFound();

        auth()->logout();
        $this->getJson(route('api.'.$resource.'.index'))->assertUnauthorized();
        $this->postJson(route('api.'.$resource.'.store'), $create)->assertUnauthorized();
        $this->getJson(route('api.'.$resource.'.show', $parameters))->assertUnauthorized();
        $this->putJson(route('api.'.$resource.'.update', $parameters), $update)->assertUnauthorized();
        $this->deleteJson(route('api.'.$resource.'.destroy', $parameters))->assertUnauthorized();
    }
}
