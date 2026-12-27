<?php

declare(strict_types=1);

namespace Tests\Feature\System;

use App\Models\User;
use App\Security\SecurityCheck;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

final class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_response_carries_security_headers(): void
    {
        $response = $this->get('/login');
        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertStringContainsString("frame-ancestors 'self'", (string) $response->headers->get('Content-Security-Policy'));
        $this->assertFalse($response->headers->has('Strict-Transport-Security'));

        $secure = $this->get('https://localhost/login');
        $this->assertStringContainsString('max-age=31536000', (string) $secure->headers->get('Strict-Transport-Security'));
    }

    public function test_signed_in_pages_are_not_stored_by_the_browser(): void
    {
        $response = $this->actingAs(User::factory()->create())->get('/');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_login_is_limited_per_account_across_ip_addresses(): void
    {
        $user = User::factory()->create(['email' => 'client@example.com']);
        for ($i = 0; $i < 20; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.'.$i])
                ->post('/login', ['email' => 'client@example.com', 'password' => 'gresita-'.$i])->assertSessionHasErrors('email');
        }
        // de pe o adresă nouă, chiar și parola corectă e refuzată cât timp contul e blocat
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.200'])
            ->post('/login', ['email' => 'client@example.com', 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertNotNull($user->fresh());
    }

    public function test_password_reset_closes_sessions_opened_with_the_old_password(): void
    {
        config(['session.driver' => 'database']);
        $user = User::factory()->create();
        $other = User::factory()->create();
        foreach ([[$user, 'a'], [$user, 'b'], [$other, 'c']] as [$u, $id]) {
            DB::table('sessions')->insert(['id' => str_repeat($id, 40), 'user_id' => $u->getKey(), 'payload' => '', 'last_activity' => time()]);
        }
        $token = Password::broker()->createToken($user);
        $this->post('/parola/noua', ['token' => $token, 'email' => $user->email, 'password' => 'O-parola-noua-lunga-1', 'password_confirmation' => 'O-parola-noua-lunga-1'])
            ->assertRedirect(route('login'));
        $this->assertSame(0, DB::table('sessions')->where('user_id', $user->getKey())->count());
        $this->assertSame(1, DB::table('sessions')->where('user_id', $other->getKey())->count());
    }

    public function test_security_checklist_is_visible_only_to_super_admins(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/sistem')->assertNotFound();

        config(['app.debug' => true, 'vitim.setup_token' => 'un-token-de-instalare-lung']);
        $rows = collect(SecurityCheck::run(false))->keyBy('label');
        $this->assertFalse($rows['Mesajele de eroare detaliate sunt oprite']['ok']);
        $this->assertFalse($rows['Tokenul de instalare a fost scos']['ok']);
        $this->assertFalse($rows['Platforma se deschide prin HTTPS']['ok']);

        $this->actingAs($this->staff())->get('/admin/sistem')->assertOk()
            ->assertSee('Securitate')->assertSee('Tokenul de instalare a fost scos')->assertSee('de rezolvat');
    }
}
