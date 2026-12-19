<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('admin@portfolio.test|127.0.0.1');
    }

    public function test_guest_cannot_access_admin_dashboard_or_project_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.projects.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.projects.create'))->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_user_cannot_access_admin_pages(): void
    {
        $regularUser = User::factory()->create(['is_admin' => false]);

        $this->actingAs($regularUser)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($regularUser)->get(route('admin.projects.index'))->assertForbidden();
    }

    public function test_non_admin_user_cannot_log_in_through_admin_login(): void
    {
        User::factory()->create([
            'email' => 'member@portfolio.test',
            'password' => Hash::make('StrongPassword123!'),
            'is_admin' => false,
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => 'member@portfolio.test',
            'password' => 'StrongPassword123!',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_admin_can_log_in_and_log_out(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@portfolio.test',
            'password' => Hash::make('StrongPassword123!'),
        ]);

        $loginResponse = $this->post(route('admin.login.store'), [
            'email' => 'admin@portfolio.test',
            'password' => 'StrongPassword123!',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Portfolio Control Center');

        $logoutResponse = $this->post(route('admin.logout'));
        $logoutResponse->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_admin_login_is_rate_limited(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@portfolio.test',
            'password' => Hash::make('StrongPassword123!'),
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('admin.login'))->post(route('admin.login.store'), [
                'email' => 'admin@portfolio.test',
                'password' => 'wrong-password',
            ])->assertRedirect(route('admin.login'));
        }

        $throttled = $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => 'admin@portfolio.test',
            'password' => 'StrongPassword123!',
        ]);

        $throttled->assertRedirect(route('admin.login'));
        $throttled->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_artisan_command_creates_hashed_admin_account_interactively(): void
    {
        $this->artisan('portfolio:admin:create')
            ->expectsQuestion('Admin name', 'Portfolio Owner')
            ->expectsQuestion('Admin email', 'owner@portfolio.test')
            ->expectsQuestion('Password (minimum 10 characters)', 'VerySecurePass!2026')
            ->expectsQuestion('Confirm password', 'VerySecurePass!2026')
            ->assertSuccessful();

        $user = User::query()->where('email', 'owner@portfolio.test')->first();

        $this->assertNotNull($user);
        $this->assertTrue($user->isAdmin());
        $this->assertNotSame('VerySecurePass!2026', $user->password);
        $this->assertTrue(Hash::check('VerySecurePass!2026', $user->password));
    }
}
