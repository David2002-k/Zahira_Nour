<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_guest_can_open_account_registration_or_login_from_homepage(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('class="home-footer-register-link btn btn-light btn-sm mb-2" href="'.route('register').'"', false)
            ->assertSee('class="home-footer-login-link btn btn-outline-light btn-sm" href="'.route('login').'"', false)
            ->assertDontSee('Votre adresse e-mail');
    }

    public function test_authenticated_client_can_open_their_dashboard_from_homepage_footer(): void
    {
        $user = User::factory()->create([
            'role' => 'client',
        ]);

        $response = $this->actingAs($user)->get('/');

        $response
            ->assertOk()
            ->assertSee('class="home-footer-account-link btn btn-light btn-sm" href="'.route('client.dashboard').'"', false);
    }
}
