<?php

namespace Tests\Feature\Api\Admin;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_credentials_receive_401(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertUnauthorized()
            ->assertJsonPath('message', 'Email atau kata sandi tidak valid.');
    }

    public function test_admin_can_login_read_identity_and_revoke_token(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $login = $this->postJson('/api/auth/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $login->assertOk()
            ->assertJsonStructure(['data' => ['token', 'user' => ['name', 'email']]]);

        $token = $login->json('data.token');

        $this->assertDatabaseCount('personal_access_tokens', 1);

        $this->withToken($token)->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', $admin->email);

        $this->withToken($token)->postJson('/api/auth/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Logout berhasil.');

        $this->assertDatabaseCount('personal_access_tokens', 0);

        Auth::forgetGuards();

        $this->withToken($token)->getJson('/api/auth/me')->assertUnauthorized();
    }

    public function test_invalid_password_receives_401(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->postJson('/api/auth/login', [
            'email' => $admin->email,
            'password' => 'incorrect-password',
        ])->assertUnauthorized();
    }

    public function test_login_requires_email_and_password(): void
    {
        $this->postJson('/api/auth/login', [])
            ->assertUnprocessable()
            ->assertInvalid([
                'email' => 'Email wajib diisi.',
                'password' => 'Kata sandi wajib diisi.',
            ]);
    }

    public function test_login_rejects_non_string_credentials_with_422(): void
    {
        $this->postJson('/api/auth/login', [
            'email' => ['admin@demo.com'],
            'password' => ['password123'],
        ])->assertUnprocessable()
            ->assertInvalid([
                'email' => 'Format email tidak valid.',
                'password' => 'Kata sandi harus berupa teks.',
            ]);
    }

    public function test_local_demo_admin_can_sign_in_with_seeded_credentials(): void
    {
        $this->seed(AdminUserSeeder::class);

        $this->postJson('/api/auth/login', [
            'email' => 'admin@demo.com',
            'password' => 'password123',
        ])->assertOk()
            ->assertJsonPath('data.user.email', 'admin@demo.com');
    }
}
