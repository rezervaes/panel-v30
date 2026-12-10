<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NegocioHorarioApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_horarios_se_gestionan_desde_el_negocio(): void
    {
        $usuario = User::create([
            'nombre' => 'Usuario', 'apellido' => 'Prueba',
            'email' => 'horarios@example.test', 'password' => 'password123',
        ]);
        $negocio = $usuario->negocios()->create(['nombre' => 'Local', 'direccion' => 'Centro', 'slug' => 'local']);
        $otro = $usuario->negocios()->create(['nombre' => 'Otro', 'direccion' => 'Centro', 'slug' => 'otro']);
        $url = route('api.negocio.horario.index', $negocio);
        $detalle = route('single.negocio', $negocio);
        $franja = ['franja_inicio' => '09:00', 'franja_final' => '11:00'];

        $this->getJson($url)->assertUnauthorized();
        $this->withoutVite()->actingAs($usuario);
        $this->get($detalle)->assertOk()->assertSee('Añadir franja');
        $this->postJson($url, $franja)->assertUnprocessable()->assertJsonValidationErrors(['dia', 'fecha']);
        $this->postJson($url, $franja + ['dia' => 'monday', 'fecha' => '2026-12-02'])
            ->assertUnprocessable()->assertJsonValidationErrors('dia');

        $uuid = $this->postJson($url, $franja + ['dia' => 'monday'])
            ->assertCreated()->assertJsonPath('data.bloqueo', false)->json('data.uuid');
        $this->getJson($url)->assertOk()->assertJsonPath('total', 1);
        $this->getJson("$url/$uuid")->assertOk()->assertJsonPath('dia', 'monday');
        $this->getJson(route('api.negocio.horario.show', [$otro, $uuid]))->assertNotFound();
        $this->patchJson("$url/$uuid", ['franja_inicio' => '12:00'])
            ->assertUnprocessable()->assertJsonValidationErrors('franja_final');
        $this->post("$url/$uuid", [
            '_method' => 'PATCH', 'dia' => '', 'fecha' => '2026-12-02', 'bloqueo' => '1',
        ], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('data.bloqueo', true);
        $this->get($detalle)->assertOk()->assertSee('02/12/2026')->assertSee('Bloqueada');

        $ajeno = User::create([
            'nombre' => 'Otro', 'apellido' => 'Usuario',
            'email' => 'ajeno@example.test', 'password' => 'password123',
        ]);
        $this->actingAs($ajeno)->getJson("$url/$uuid")->assertForbidden();
        $this->get($detalle)->assertForbidden();
        $this->actingAs($usuario)->deleteJson("$url/$uuid")->assertOk();
        $this->getJson("$url/$uuid")->assertNotFound();
        $this->assertSoftDeleted('negocios_horarios', ['uuid' => $uuid]);
    }
}
