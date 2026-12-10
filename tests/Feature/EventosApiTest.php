<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventosApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_manage_events_and_their_resources(): void
    {
        Storage::fake();
        $usuario = $this->crearUsuario('organizador@example.test');
        $negocio = $usuario->negocios()->create([
            'nombre' => 'Mi negocio',
            'direccion' => 'Centro',
            'slug' => 'mi-negocio',
        ]);

        $this->withoutVite()->actingAs($usuario);
        $datosEvento = [
            'negocio_id' => $negocio->uuid,
            'nombre' => 'Concierto',
            'fecha' => '2026-12-01 18:00:00',
            'ciudad' => 'Madrid',
            'direccion' => 'Centro',
        ];
        $eventos = '/api/v1/evento';
        $uuid = $this->postJson($eventos, $datosEvento)->assertCreated()->json('data.uuid');
        $otroEvento = $this->postJson($eventos, $datosEvento)->assertCreated()->json('data.uuid');
        $evento = "$eventos/$uuid";
        $detalle = route('single.evento', $uuid);
        $this->get($detalle)->assertOk()
            ->assertSee('modal_editar_evento')
            ->assertSee('modal_crear_entrada')
            ->assertDontSee('modal_crear_topping');

        $this->getJson($eventos)->assertOk()->assertJsonPath('total', 2);
        $this->getJson($evento)->assertOk()->assertJsonPath('uuid', $uuid);
        $eventoActualizado = $this->post($evento, [
            '_method' => 'PATCH',
            'visible' => '0',
            'banner' => UploadedFile::fake()->image('evento.png'),
        ], ['Accept' => 'application/json'])
            ->assertOk()->assertJsonPath('data.visible', false);
        Storage::assertExists($eventoActualizado->json('data.banner'));

        $datosEntrada = ['nombre' => 'General', 'precio' => '12.50'];
        $this->postJson("$evento/entradas", $datosEntrada + ['icono' => 'icono.png'])
            ->assertUnprocessable()->assertJsonValidationErrors('icono');
        $entradaCreada = $this->post("$evento/entradas", $datosEntrada + [
            'icono' => UploadedFile::fake()->image('icono.png'),
            'banner' => UploadedFile::fake()->image('entrada.png'),
        ], ['Accept' => 'application/json'])
            ->assertCreated()->assertJsonPath('data.slug', 'general')->assertJsonPath('data.precio', '12.50');
        $entradaUuid = $entradaCreada->json('data.uuid');
        Storage::assertExists([$entradaCreada->json('data.icono'), $entradaCreada->json('data.banner')]);
        $this->postJson("$evento/entradas", $datosEntrada + ['slug' => 'otro'])
            ->assertUnprocessable()->assertJsonValidationErrors('slug');
        $this->patchJson("$evento/entradas/$entradaUuid", ['nombre' => 'General actualizado', 'slug' => 'otro'])
            ->assertOk()->assertJsonPath('data.slug', 'general')
            ->assertJsonPath('data.icono', $entradaCreada->json('data.icono'))
            ->assertJsonPath('data.banner', $entradaCreada->json('data.banner'));
        $this->getJson("$eventos/$otroEvento/entradas/$entradaUuid")->assertNotFound();
        $this->postJson("$eventos/$otroEvento/toppings", ['entrada_id' => $entradaUuid, 'nombre' => 'Extra'])
            ->assertNotFound();

        $datosPorRecurso = [
            'entradas' => [$entradaUuid, ['stock' => 25]],
            'toppings' => [
                $this->postJson("$evento/toppings", ['entrada_id' => $entradaUuid, 'nombre' => 'Extra'])
                    ->assertCreated()->json('data.uuid'),
                ['nombre' => 'Extra actualizado'],
            ],
            'reservas' => [
                $this->postJson("$evento/reservas", [
                    'codigo' => 'R001',
                    'cliente' => ['nombre' => 'Ana'],
                    'pedido' => ['entrada_uuid' => $entradaUuid, 'cantidad' => 1],
                    'checkout' => ['estado' => 'pendiente'],
                ])->assertCreated()->json('data.uuid'),
                ['codigo' => 'R001', 'checkout' => ['estado' => 'pagado']],
            ],
        ];

        foreach ($datosPorRecurso as $recurso => [$id, $cambios]) {
            $url = "$evento/$recurso/$id";
            $this->getJson("$evento/$recurso")->assertOk()->assertJsonPath('total', 1);
            $this->getJson($url)->assertOk()->assertJsonPath('uuid', $id);
            $this->patchJson($url, $cambios)->assertOk()->assertJsonFragment($cambios);
        }

        $this->get($detalle)->assertOk()
            ->assertSee('modal_crear_topping')
            ->assertSee('modal_crear_reserva')
            ->assertSee('R001')
            ->assertSee('Ana');

        $this->postJson("$eventos/$otroEvento/reservas", [
            'codigo' => 'R002',
            'cliente' => ['nombre' => 'Ana'],
            'pedido' => ['entrada_uuid' => $entradaUuid, 'cantidad' => 1],
            'checkout' => ['estado' => 'pendiente'],
        ])->assertUnprocessable()->assertJsonValidationErrors('pedido.entrada_uuid');

        $this->actingAs($this->crearUsuario('otro@example.test'));
        $this->get($detalle)->assertForbidden();
        $this->getJson($eventos)->assertOk()->assertJsonPath('total', 0);
        $this->postJson($eventos, $datosEvento)->assertNotFound();
        $this->getJson($evento)->assertForbidden();
        $this->patchJson("$evento/entradas/$entradaUuid", ['stock' => 0])->assertForbidden();
        $this->deleteJson($evento)->assertForbidden();

        $this->actingAs($usuario);
        foreach (array_reverse($datosPorRecurso, preserve_keys: true) as $recurso => [$id]) {
            $url = "$evento/$recurso/$id";
            $this->deleteJson($url)->assertOk();
            $this->getJson($url)->assertNotFound();
        }
        $this->deleteJson($evento)->assertOk();
        $this->getJson($evento)->assertNotFound();
    }

    private function crearUsuario(string $email): User
    {
        return User::create([
            'nombre' => 'Usuario',
            'apellido' => 'Prueba',
            'email' => $email,
            'password' => 'password123',
        ]);
    }
}
