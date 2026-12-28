<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class IntegracionesTest extends TestCase
{
    use RefreshDatabase;

    public function test_didit_crea_sesion_y_recibe_decision(): void
    {
        config(['services.didit.api_key' => 'test', 'services.didit.workflow_id' => 'test',
            'services.didit.webhook_secret' => 'test', 'services.didit.api_url' => 'https://didit.test',
            'services.didit.callback_url' => url('/didit/callback')]);
        $user = User::create(['nombre' => 'Ana', 'apellido' => 'Gil', 'email' => 'ana@example.com', 'password' => 'test']);
        $negocio = $user->negocios()->create(['nombre' => 'Taller', 'direccion' => 'Mayor 1', 'c_postal' => '03001', 'ciudad' => 'Alicante']);
        $id = (string) Str::uuid();
        $url = 'https://verify.didit.me/test';
        Http::fake(['*' => Http::response(['session_id' => $id, 'url' => $url])]);
        $uuid = $this->actingAs($user)->postJson("/api/v1/negocio/{$negocio->uuid}/kyc")
            ->assertCreated()->assertJsonPath('data.url', $url)->json('data.uuid');
        $payload = Http::recorded()->first()[0]->data();
        $this->assertSame($uuid, $payload['vendor_data']);
        $this->get($payload['callback'])->assertRedirect(route('single.negocio', $negocio));

        $event = ['timestamp' => time(), 'webhook_type' => 'status.updated', 'vendor_data' => $uuid,
            'session_id' => $id, 'status' => 'Approved'];
        $this->postJson('/api/webhook/didit', $event, [
            'X-Timestamp' => (string) $event['timestamp'],
            'X-Signature' => hash_hmac('sha256', json_encode($event), 'test'),
        ])->assertOk();
        $this->assertDatabaseHas('negocios_kyc', ['uuid' => $uuid, 'estado' => 'aprobado']);
    }

    public function test_stripe_valida_la_firma(): void
    {
        config(['cashier.webhook.secret' => 'test']);
        $event = ['object' => 'event', 'type' => 'customer.created'];
        $this->postJson('/api/webhook/stripe', $event)->assertStatus(400);
        $ts = time();
        $signature = hash_hmac('sha256', $ts.'.'.json_encode($event), 'test');
        $this->postJson('/api/webhook/stripe', $event, ['Stripe-Signature' => "t=$ts,v1=$signature"])->assertOk();
    }
}
