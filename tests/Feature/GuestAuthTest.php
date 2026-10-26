<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_pages_render_with_partial_layout(): void
    {
        $this->get('/')->assertOk()->assertSee('fh5co-nav', false)->assertSee('fh5co-footer', false);
        $this->get('/auth')->assertOk()->assertSee('name="username"', false)->assertSee('name="password"', false);
        $this->get('/register')->assertOk()
            ->assertSee('name="name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_login_with_same_username_and_password_goes_to_dashboard(): void
    {
        $this->post('/auth', ['username' => 'admin', 'password' => 'admin'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_login_with_different_username_and_password_returns_to_login_with_alert(): void
    {
        $this->post('/auth', ['username' => 'admin', 'password' => 'salah'])
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }
}
