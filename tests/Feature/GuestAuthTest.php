<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class GuestAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_pages_render_with_partial_layout(): void
    {
        $this->get('/')->assertOk()->assertSee('fh5co-nav', false)->assertSee('fh5co-footer', false);
        $this->get('/auth')->assertOk()->assertSee('name="email"', false)->assertSee('name="password"', false);
        $this->get('/register')->assertOk()
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_login_with_seeded_admin_credentials_redirects_to_dashboard(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@creativa.com',
            'password' => 'admin123',
        ]);

        $this->post('/auth', ['email' => 'admin@creativa.com', 'password' => 'admin123'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_login_with_wrong_password_returns_to_login_with_alert(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@creativa.com',
            'password' => 'admin123',
        ]);

        $this->post('/auth', ['email' => 'admin@creativa.com', 'password' => 'salah'])
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_register_assigns_pelanggan_role_and_logs_the_user_in(): void
    {
        $this->post('/register', [
            'name' => 'Budi Pelanggan',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('menu'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => User::ROLE_PELANGGAN,
        ]);

        $this->get(route('menu'))
            ->assertOk()
            ->assertSee('nav-account', false)
            ->assertSee('Budi Pelanggan')
            ->assertSee('Pelanggan');
    }

    public function test_pelanggan_cannot_access_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertForbidden();
    }

    public function test_forgot_password_page_renders(): void
    {
        $this->get('/forgot-password')
            ->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('Kirim Link Reset');
    }

    public function test_forgot_password_sends_reset_link_to_registered_email(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_user_can_reset_password_with_a_new_password(): void
    {
        $user = User::factory()->create(['email' => 'budi@example.com']);
        $token = Password::createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('passwordbaru123', $user->fresh()->password));
    }
}
