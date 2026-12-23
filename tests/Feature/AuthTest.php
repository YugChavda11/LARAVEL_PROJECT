<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'email'    => 'admin@yr.net',
            'password' => bcrypt('Admin@1234'),
        ]);
    }

    // ── Login page ─────────────────────────────────────────────────────────

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Administrator Sign In');
    }

    public function test_authenticated_user_is_redirected_from_login(): void
    {
        $admin = $this->createAdmin();
        $response = $this->actingAs($admin)->get('/login');
        $response->assertRedirect('/dashboard');
    }

    // ── Login submission ───────────────────────────────────────────────────

    public function test_admin_can_login_with_correct_credentials(): void
    {
        $admin = $this->createAdmin();

        $response = $this->post('/login', [
            'email'    => 'admin@yr.net',
            'password' => 'Admin@1234',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect('/dashboard');
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $this->createAdmin();

        $response = $this->post('/login', [
            'email'    => 'admin@yr.net',
            'password' => 'wrongpassword',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_login_requires_email_and_password(): void
    {
        $response = $this->post('/login', []);
        $response->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_requires_valid_email_format(): void
    {
        $response = $this->post('/login', [
            'email'    => 'not-an-email',
            'password' => 'password',
        ]);
        $response->assertSessionHasErrors('email');
    }

    // ── Logout ─────────────────────────────────────────────────────────────

    public function test_admin_can_logout(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)->post('/logout');

        $this->assertGuest();
    }

    // ── Auth middleware ────────────────────────────────────────────────────

    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_unauthenticated_user_cannot_access_devices(): void
    {
        $response = $this->get('/network-devices');
        $response->assertRedirect('/login');
    }

    public function test_unauthenticated_user_cannot_access_categories(): void
    {
        $response = $this->get('/categories');
        $response->assertRedirect('/login');
    }

    public function test_unauthenticated_user_cannot_access_maintenance(): void
    {
        $response = $this->get('/maintenance');
        $response->assertRedirect('/login');
    }

    public function test_unauthenticated_user_cannot_access_reports(): void
    {
        $response = $this->get('/reports');
        $response->assertRedirect('/login');
    }
}
