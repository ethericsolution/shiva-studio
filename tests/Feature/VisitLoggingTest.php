<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitLoggingTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_and_book_visit_are_separate_and_visits_are_logged(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Account information')
            ->assertSee('Visit history')
            ->assertSee('No visits have been recorded yet.')
            ->assertSee('Book a visit')
            ->assertDontSee('Book your visit')
            ->assertSee('Shiva Studio logo')
            ->assertSee('Instagram')
            ->assertSee('Sign out')
            ->assertDontSee($user->user_code);
        $this->assertSame(0, $user->visits()->count());

        $this->get(route('dashboard.book-visit.create'))
            ->assertOk()
            ->assertSee('Book your visit')
            ->assertSee('Six-digit booking code')
            ->assertDontSee($user->user_code);

        $this->from(route('dashboard.book-visit.create'))
            ->post('/dashboard/book-visit', ['user_code' => '000000'])
            ->assertRedirect(route('dashboard.book-visit.create'))
            ->assertSessionHasErrors('user_code');
        $this->assertSame(0, $user->visits()->count());

        $this->post('/dashboard/book-visit', ['user_code' => $user->user_code])
            ->assertRedirect('/dashboard');
        $this->assertSame(1, $user->visits()->count());

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Visit history')
            ->assertDontSee('Status')
            ->assertSee('Account information')
            ->assertDontSee('Book your visit')
            ->assertSee($user->name)
            ->assertSee($user->email)
            ->assertSee('Member since')
            ->assertSee('Total visits')
            ->assertSee('Latest visit')
            ->assertSee('Shiva Studio logo')
            ->assertSee('bg-cream')
            ->assertDontSee($user->user_code);
        $this->assertSame(1, $user->visits()->count());
        $this->assertDatabaseHas('visits', ['user_id' => $user->id]);

        $this->get(route('dashboard.book-visit.create'))->assertOk();
        $this->post('/dashboard/book-visit', ['user_code' => $user->user_code])
            ->assertRedirect('/dashboard');
        $this->assertSame(2, $user->visits()->count());

        $this->post('/logout')->assertRedirect('/login');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Visit history')
            ->assertDontSee('Book your visit');
        $this->assertSame(2, $user->visits()->count());
    }

    public function test_dashboard_paginates_booked_visits(): void
    {
        $otherUser = User::factory()->create();
        $otherUser->visits()->create(['visited_at' => now()->subDays(3)]);
        $user = User::factory()->create();

        foreach (range(1, 16) as $minute) {
            $user->visits()->create(['visited_at' => now()->subMinutes($minute)]);
        }

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('page=2')
            ->assertSee('class="px-6 py-4 text-ink">1</td>', false)
            ->assertDontSee('class="px-6 py-4 text-ink">17</td>', false);

        $this->get('/dashboard?page=2')
            ->assertOk()
            ->assertSee('class="px-6 py-4 text-ink">16</td>', false);
    }

    public function test_dashboard_only_displays_the_authenticated_users_visits(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $userVisit = $user->visits()->create(['visited_at' => now()->subDays(2)]);
        $otherVisit = $otherUser->visits()->create(['visited_at' => now()->subDay()]);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee($userVisit->visited_at->format('M j, Y · g:i A'))
            ->assertDontSee($otherVisit->visited_at->format('M j, Y · g:i A'))
            ->assertSee('Visit history');

        $this->get(route('dashboard.book-visit.create'))
            ->assertOk()
            ->assertSee('Book your visit');
    }

    public function test_unverified_users_cannot_access_the_dashboard(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('verification.notice'));

        $this->assertSame(0, $user->visits()->count());
    }
}
