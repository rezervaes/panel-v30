<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CuentaCobroPredeterminadoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
        });
        Schema::create('cuentas_cobro', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid');
            $table->unsignedBigInteger('usuario_id');
            $table->boolean('predeterminado')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
        DB::table('users')->insert([['id' => 1], ['id' => 2]]);
        DB::table('cuentas_cobro')->insert([
            ['id' => 1, 'uuid' => '6bf4efc6-3876-4b4d-9bb9-e980b387944e', 'usuario_id' => 1, 'predeterminado' => true],
            ['id' => 2, 'uuid' => '428e09c2-053e-470a-a52a-acdf4007e445', 'usuario_id' => 1, 'predeterminado' => false],
            ['id' => 3, 'uuid' => '28fcf7d4-230a-4257-8325-ac525bad6cdf', 'usuario_id' => 2, 'predeterminado' => true],
        ]);
        $this->actingAs(User::findOrFail(1));
    }

    public function test_selecting_an_account_unsets_other_defaults_for_the_same_user(): void
    {
        $this->updateAccount(2)->assertOk();
        $this->assertDatabaseHas('cuentas_cobro', ['id' => 1, 'predeterminado' => false]);
        $this->assertDatabaseHas('cuentas_cobro', ['id' => 2, 'predeterminado' => true]);
        $this->assertDatabaseHas('cuentas_cobro', ['id' => 3, 'predeterminado' => true]);

        $this->updateAccount(1)->assertOk();
        $this->assertSame(1, DB::table('cuentas_cobro')->where('usuario_id', 1)->where('predeterminado', true)->count());
        $this->assertDatabaseHas('cuentas_cobro', ['id' => 1, 'predeterminado' => true]);
    }

    public function test_reselecting_the_default_keeps_it_selected_and_ignores_other_fields(): void
    {
        $this->updateAccount(1, ['predeterminado' => false, 'titular' => 'No modificar', 'usuario_id' => 2])->assertOk();
        $this->assertDatabaseHas('cuentas_cobro', ['id' => 1, 'predeterminado' => true]);
        $this->assertDatabaseHas('cuentas_cobro', ['id' => 1, 'usuario_id' => 1]);
        $this->assertDatabaseHas('cuentas_cobro', ['id' => 2, 'predeterminado' => false]);
    }

    public function test_cannot_update_another_users_account(): void
    {
        $this->updateAccount(3)->assertForbidden();
        $this->assertDatabaseHas('cuentas_cobro', ['id' => 1, 'predeterminado' => true]);
    }

    private function updateAccount(int $id, array $data = [])
    {
        $uuid = DB::table('cuentas_cobro')->where('id', $id)->value('uuid');

        return $this->putJson(route('api.cuentaCobro.update', ['cuentaCobro' => $uuid]), $data);
    }
}
