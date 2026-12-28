<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_sign_in_and_view_all_users_and_visits(): void
    {
        $admin = Admin::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('admin-password'),
        ]);
        $user = User::factory()->create([
            'name' => 'Customer One',
            'email' => 'customer@example.com',
        ]);
        $visit = $user->visits()->create([
            'visited_at' => now()->subDay(),
        ]);
        User::factory()->create([
            'name' => 'Customer Two',
            'email' => 'customer-two@example.com',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'admin-password',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin dashboard')
            ->assertSee('Total users')
            ->assertSee('Total visits')
            ->assertSee(route('admin.users.index'))
            ->assertSee(route('admin.visits.index'))
            ->assertDontSee($user->email);

        $this->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('User master')
            ->assertSee('Customer One')
            ->assertSee('customer@example.com')
            ->assertSee('Customer Two')
            ->assertDontSee($user->user_code);

        $this->get(route('admin.visits.index'))
            ->assertOk()
            ->assertSee('Visit master')
            ->assertSee('Customer One')
            ->assertSee('customer@example.com')
            ->assertSee($visit->visited_at->format('M j, Y · g:i A'))
            ->assertDontSee($user->user_code);

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
    }

    public function test_customer_accounts_cannot_access_admin_routes_or_sign_in_as_admin(): void
    {
        $user = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => Hash::make('customer-password'),
        ]);

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => $user->email,
                'password' => 'customer-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_admin_login_is_throttled_after_five_failed_attempts(): void
    {
        $email = 'admin-limit@example.com';
        $throttleKey = 'admin-login:'.Str::transliterate(Str::lower($email).'|127.0.0.1');
        RateLimiter::clear($throttleKey);

        foreach (range(1, 5) as $attempt) {
            $this->from(route('admin.login'))
                ->post(route('admin.login.store'), [
                    'email' => $email,
                    'password' => 'wrong-password',
                ])
                ->assertRedirect(route('admin.login'))
                ->assertSessionHasErrors('email');
        }

        $this->assertTrue(RateLimiter::tooManyAttempts($throttleKey, 5));

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => $email,
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email', 'Too many login attempts. Please try again later.');
    }

    public function test_admin_can_be_created_with_the_private_artisan_command(): void
    {
        $this->artisan('admin:create', [
            'name' => 'Private Admin',
            'email' => 'private-admin@example.com',
        ])
            ->expectsQuestion('Admin password', 'a-long-admin-password')
            ->expectsQuestion('Confirm admin password', 'a-long-admin-password')
            ->assertExitCode(0);

        $admin = Admin::query()->where('email', 'private-admin@example.com')->firstOrFail();

        $this->assertSame('Private Admin', $admin->name);
        $this->assertTrue(Hash::check('a-long-admin-password', $admin->password));
    }
}
