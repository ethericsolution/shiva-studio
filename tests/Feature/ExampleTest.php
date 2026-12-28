<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_homepage_shows_the_salon_content_and_guest_account_links(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Luxury nail care studio')
            ->assertSee('Our services')
            ->assertSee('Choose your perfect treatment')
            ->assertSee('Find your next look')
            ->assertSee('Instagram')
            ->assertSee('+52 55 2219 4660')
            ->assertSee('x-data="{ mobileMenuOpen: false }"', false)
            ->assertSee('x-show="mobileMenuOpen"', false)
            ->assertSee(route('login'))
            ->assertSee(route('register'));
    }

    public function test_the_homepage_links_signed_in_users_to_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertOk()
            ->assertSee(route('dashboard'))
            ->assertSee('Dashboard');
    }
}
