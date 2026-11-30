<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_user_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Pelanggan Baru',
            'email' => 'pelanggan@ymwwardrobe.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'pelanggan@ymwwardrobe.id',
            'name' => 'Pelanggan Baru',
            'role' => 'user',
        ]);

        // Verifikasi popup notifikasi muncul dengan tombol tutup (✕)
        $followResponse = $this->get(route('home'));
        $followResponse->assertSee('Akun berhasil dibuat! Selamat datang di YMW Wardrobe.');
        $followResponse->assertSee('notification-alert');
        $followResponse->assertSee('aria-label="Tutup"', false);
    }

    public function test_user_can_login(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@ymwwardrobe.id',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        // Verifikasi popup notifikasi muncul dengan tombol tutup (✕)
        $followResponse = $this->get(route('home'));
        $followResponse->assertSee('Selamat datang kembali');
        $followResponse->assertSee('notification-alert');
        $followResponse->assertSee('aria-label="Tutup"', false);
    }

    public function test_user_can_logout(): void
    {
        $user = User::where('email', 'admin@ymwwardrobe.id')->first();
        $this->actingAs($user);

        $response = $this->post('/logout');

        $response->assertRedirect(route('home'));
        $this->assertGuest();

        // Verifikasi popup notifikasi muncul dengan tombol tutup (✕)
        $followResponse = $this->get(route('home'));
        $followResponse->assertSee('Anda telah berhasil keluar.');
        $followResponse->assertSee('notification-alert');
        $followResponse->assertSee('aria-label="Tutup"', false);
    }

    public function test_guest_can_view_dedicated_login_and_register_pages(): void
    {
        $loginResponse = $this->get(route('login'));
        $loginResponse->assertStatus(200);
        $loginResponse->assertSee('Masuk');
        $loginResponse->assertSee(route('register'));

        $registerResponse = $this->get(route('register'));
        $registerResponse->assertStatus(200);
        $registerResponse->assertSee('Daftar');
        $registerResponse->assertSee(route('login'));
    }

    public function test_navbar_has_direct_link_to_login_for_guest(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSee('href="'.route('login').'"', false);
        $response->assertDontSee('id="auth-modal"', false);
    }

    public function test_login_page_displays_google_login_button(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertSee(route('auth.google'));
        $response->assertSee('Masuk dengan Google');
    }

    public function test_user_can_redirect_to_google(): void
    {
        $response = $this->get(route('auth.google'));
        $response->assertRedirect();
        $this->assertStringContainsString('accounts.google.com', $response->headers->get('Location'));
    }

    public function test_user_can_authenticate_via_google_callback(): void
    {
        $abstractUser = \Mockery::mock('Laravel\Socialite\Two\User');
        $abstractUser->shouldReceive('getId')->andReturn('google-123456');
        $abstractUser->shouldReceive('getEmail')->andReturn('googleuser@example.com');
        $abstractUser->shouldReceive('getName')->andReturn('Google User');
        $abstractUser->shouldReceive('getNickname')->andReturn('googleuser');
        $abstractUser->shouldReceive('getAvatar')->andReturn(null);

        $provider = \Mockery::mock('Laravel\Socialite\Contracts\Provider');
        $provider->shouldReceive('stateless')->andReturnSelf();
        $provider->shouldReceive('user')->andReturn($abstractUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'googleuser@example.com',
            'google_id' => 'google-123456',
            'name' => 'Google User',
        ]);
    }
}
