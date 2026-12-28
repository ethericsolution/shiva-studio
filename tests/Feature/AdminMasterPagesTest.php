<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMasterPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_links_to_separate_user_and_visit_pages(): void
    {
        $admin = Admin::factory()->create();
        $user = User::factory()->create();
        $user->visits()->create(['visited_at' => now()]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total users')
            ->assertSee('Total visits')
            ->assertSee(route('admin.users.index'))
            ->assertSee(route('admin.visits.index'))
            ->assertDontSee($user->email);
    }

    public function test_user_master_lists_customers_with_sequential_pagination(): void
    {
        $admin = Admin::factory()->create();
        $firstUser = User::factory()->create([
            'name' => 'Customer 1',
            'email' => 'customer1@example.com',
            'phone' => '+1 555 111 2222',
            'created_at' => now()->subMinute(),
        ]);

        foreach (range(2, 16) as $number) {
            User::factory()->create([
                'name' => "Customer {$number}",
                'email' => "customer{$number}@example.com",
                'created_at' => now()->subMinutes($number),
            ]);
        }

        $this->actingAs($admin, 'admin')
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('User master')
            ->assertSee('Customer 1')
            ->assertSee('Customer 15')
            ->assertSee('User code')
            ->assertSee($firstUser->user_code)
            ->assertDontSee('Customer 16')
            ->assertSee('page=2')
            ->assertSee('class="px-6 py-4 text-ink">1</td>', false)
            ->assertSee($firstUser->email)
            ->assertSee($firstUser->phone);

        $this->get(route('admin.users.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Customer 16')
            ->assertSee('class="px-6 py-4 text-ink">16</td>', false);
    }

    public function test_visit_master_lists_visits_with_sequential_pagination(): void
    {
        $admin = Admin::factory()->create();
        $olderUser = User::factory()->create();
        $olderUser->visits()->create(['visited_at' => now()->subDays(2)]);

        $customer = User::factory()->create([
            'name' => 'Visit Customer',
            'email' => 'visit-customer@example.com',
        ]);

        foreach (range(1, 16) as $minute) {
            $customer->visits()->create([
                'visited_at' => now()->subMinutes($minute),
            ]);
        }

        $this->actingAs($admin, 'admin')
            ->get(route('admin.visits.index'))
            ->assertOk()
            ->assertSee('Visit master')
            ->assertSee('Visit Customer')
            ->assertSee('visit-customer@example.com')
            ->assertSee('page=2')
            ->assertSee('class="px-6 py-4 text-ink">1</td>', false)
            ->assertDontSee('class="px-6 py-4 text-ink">16</td>', false);

        $this->get(route('admin.visits.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('class="px-6 py-4 text-ink">16</td>', false);
    }

    public function test_guests_are_redirected_from_both_admin_master_pages(): void
    {
        $this->get(route('admin.users.index'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.visits.index'))
            ->assertRedirect(route('admin.login'));
    }
}
