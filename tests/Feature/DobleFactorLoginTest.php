<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DobleFactorLoginTest extends TestCase
{
    use RefreshDatabase;

    private function account(bool $factor = true): array
    {
        $user = User::create(['nombre' => 'Prueba', 'apellido' => 'Login', 'email' => 'login@example.test', 'password' => 'password123']);
        $secret = app('pragmarx.google2fa')->generateSecretKey();
        if ($factor) {
            $user->dobleFactor()->create(['secret' => $secret]);
        }
        return [$user, $secret];
    }

    private function credentials(User $user, array $extra = []): array
    {
        return array_merge(['email' => $user->email, 'password' => 'password123'], $extra);
    }

    public function test_login_without_factor_remains_available(): void
    {
        [$user] = $this->account(false);
        $this->postJson(route('auth.login'), $this->credentials($user))->assertOk()->assertJsonStructure(['redirect']);
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_renders_six_initially_disabled_code_fields(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();
        $this->assertSame(6, substr_count($html, 'name="secret[]"'));
        $this->assertStringContainsString('hidden data-two-factor-challenge', $html);
        $this->assertSame(6, substr_count($html, 'maxlength="1" required disabled'));
    }

    public function test_factor_is_requested_without_creating_session_or_remember_cookie(): void
    {
        [$user] = $this->account();
        $this->postJson(route('auth.login'), $this->credentials($user, ['remember' => true]))
            ->assertUnprocessable()->assertJsonPath('code', 'two_factor_required')
            ->assertJsonValidationErrors('secret')->assertCookieMissing(Auth::guard()->getRecallerName());
        $this->assertGuest();
    }

    public function test_valid_array_code_completes_login(): void
    {
        [$user, $secret] = $this->account();
        $code = app('pragmarx.google2fa')->getCurrentOtp($secret);
        $this->postJson(route('auth.login'), $this->credentials($user, ['secret' => str_split($code)]))->assertOk();
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($secret, DB::table('users_doble_factor')->value('secret'));
        $this->assertSame($secret, $user->dobleFactor->secret);
        $this->assertArrayNotHasKey('secret', $user->dobleFactor->toArray());
    }

    public function test_wrong_password_does_not_disclose_factor(): void
    {
        [$user] = $this->account();
        $this->postJson(route('auth.login'), $this->credentials($user, ['password' => 'incorrecta']))
            ->assertUnprocessable()->assertJsonValidationErrors('email')->assertJsonMissing(['code' => 'two_factor_required']);
        $this->assertGuest();
    }

    public function test_invalid_and_malformed_codes_do_not_authenticate(): void
    {
        [$user, $secret] = $this->account();
        $code = app('pragmarx.google2fa')->getCurrentOtp($secret);
        $invalid = str_pad((string) (((int) $code + 1) % 1000000), 6, '0', STR_PAD_LEFT);
        foreach ([str_split($invalid), '123456', ['1'], [['1'], '2', '3', '4', '5', '6']] as $value) {
            $this->postJson(route('auth.login'), $this->credentials($user, ['secret' => $value]))
                ->assertUnprocessable()->assertJsonValidationErrors('secret');
            $this->assertGuest();
        }
    }

    public function test_legacy_hash_fails_closed(): void
    {
        [$user] = $this->account();
        DB::table('users_doble_factor')->update(['secret' => password_hash('legacy', PASSWORD_BCRYPT)]);
        $this->postJson(route('auth.login'), $this->credentials($user, ['secret' => str_split('123456')]))
            ->assertUnprocessable()->assertJsonPath('code', 'two_factor_required');
        $this->assertGuest();
    }

    public function test_expired_code_does_not_authenticate(): void
    {
        [$user, $secret] = $this->account();
        $google = app('pragmarx.google2fa');
        $timestamp = $google->getTimestamp() - 100;
        do {
            $code = $google->oathTotp($secret, $timestamp--);
        } while ($google->verifyKey($secret, $code));
        $this->postJson(route('auth.login'), $this->credentials($user, ['secret' => str_split($code)]))
            ->assertUnprocessable()->assertJsonValidationErrors('secret');
        $this->assertGuest();
    }

    public function test_enrollment_keeps_an_encrypted_token_and_does_not_replace_it(): void
    {
        [$user] = $this->account(false);
        $this->actingAs($user)->postJson(route('api.doblefactor.store'))->assertOk()->assertJsonStructure(['qr']);
        $factor = $user->dobleFactor()->firstOrFail();
        $this->assertNotSame($factor->secret, $factor->getRawOriginal('secret'));
        $this->postJson(route('api.doblefactor.store'))->assertStatus(409);
        $this->assertSame(1, $user->dobleFactor()->count());
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        [$user] = $this->account();
        for ($i = 0; $i < 6; $i++) {
            $this->postJson(route('auth.login'), $this->credentials($user))->assertUnprocessable();
        }
        $this->postJson(route('auth.login'), $this->credentials($user))->assertStatus(429);
        $this->assertGuest();
    }
}
