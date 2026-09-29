<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['email' => 'admin@lab.test', 'password' => 'rahasia-123']);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        foreach (['/admin', '/admin/creators', '/admin/creators/create', '/admin/works', '/admin/works/create'] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }

        $this->post('/admin/creators')->assertRedirect(route('admin.login'));
    }

    public function test_login_page_is_reachable_but_not_linked_publicly(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Login Admin');
        $this->get('/')->assertDontSee('/admin/login');
    }

    public function test_admin_can_log_in_and_is_sent_to_creators(): void
    {
        $admin = $this->admin();

        $this->post('/admin/login', ['email' => 'admin@lab.test', 'password' => 'rahasia-123'])
            ->assertRedirect(route('admin.creators.index'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_session_is_regenerated_on_login(): void
    {
        $this->admin();
        $this->startSession();
        $before = session()->getId();

        $this->post('/admin/login', ['email' => 'admin@lab.test', 'password' => 'rahasia-123']);

        $this->assertNotSame($before, session()->getId());
    }

    public function test_wrong_password_fails(): void
    {
        $this->admin();

        $this->from('/admin/login')
            ->post('/admin/login', ['email' => 'admin@lab.test', 'password' => 'salah'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors(['email' => 'Email atau password salah.']);

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        $this->admin();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'admin@lab.test', 'password' => 'salah']);
        }

        // Percobaan ke-6 ditolak walau password benar.
        $this->post('/admin/login', ['email' => 'admin@lab.test', 'password' => 'rahasia-123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertStringContainsString('Terlalu banyak percobaan login', session('errors')->first('email'));
    }

    public function test_logged_in_admin_is_redirected_away_from_login(): void
    {
        $this->actingAs($this->admin())->get('/admin/login')->assertRedirect(route('admin.creators.index'));
    }

    public function test_admin_can_log_out(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/logout')
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}
