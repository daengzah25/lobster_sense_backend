<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LoginPageTest extends TestCase
{
    public function test_login_page_matches_the_mobile_login_content(): void
    {
        config(['google.client_id' => null]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Pantau dan kontrol kolam lobster kamu.')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('Login Google belum dikonfigurasi')
            ->assertSee(asset('images/lobster-sense.png'), false);
    }

    public function test_authenticated_users_are_redirected_to_the_dashboard(): void
    {
        $user = new User([
            'name' => 'Hamzah',
            'email' => 'hamzah@example.com',
        ]);

        $this->actingAs($user)
            ->get('/')
            ->assertRedirect(route('dashboard'));
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/dashboard')
            ->assertRedirect(route('login'));
    }

    public function test_web_login_requires_email_and_password(): void
    {
        $this->from('/login')
            ->post('/login')
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_google_login_reports_missing_server_configuration(): void
    {
        config(['google.client_id' => null]);

        $this->from('/')
            ->post(route('auth.google'), ['credential' => 'unused'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'google' => 'Login Google belum dikonfigurasi di server.',
            ]);
    }
}
