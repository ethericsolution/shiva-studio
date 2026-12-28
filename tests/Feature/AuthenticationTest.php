<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_requires_a_phone_number(): void
    {
        $this->post('/register', [
            'name' => 'Visitor One',
            'email' => 'visitor@example.com',
            'password' => 'long-password',
            'password_confirmation' => 'long-password',
        ])
            ->assertRedirect()
            ->assertSessionHasErrors('phone');

        $this->assertDatabaseMissing('users', ['email' => 'visitor@example.com']);
    }

    public function test_registration_sends_an_email_verification_link_and_blocks_the_dashboard(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'name' => 'Visitor One',
            'email' => 'visitor@example.com',
            'phone' => '+1 555 123 4567',
            'password' => 'long-password',
            'password_confirmation' => 'long-password',
        ]);

        $user = User::where('email', 'visitor@example.com')->firstOrFail();

        $response->assertRedirect(route('verification.notice'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('+1 555 123 4567', $user->phone);
        $this->assertNull($user->email_verified_at);
        $this->assertSame(0, $user->visits()->count());
        Notification::assertSentTo($user, VerifyEmail::class);

        $this->get('/dashboard')->assertRedirect(route('verification.notice'));
        $this->get(route('verification.notice'))
            ->assertOk()
            ->assertSee($user->email)
            ->assertDontSee($user->user_code)
            ->assertSee('Resend verification email');

        $this->assertMatchesRegularExpression('/^\d{6}$/', $user->user_code);
    }

    public function test_a_user_can_verify_their_email_with_a_signed_link(): void
    {
        $user = User::factory()->unverified()->create([
            'phone' => '+1 555 123 4567',
        ]);
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addHour(),
            [
                'id' => $user->getKey(),
                'hash' => sha1($user->getEmailForVerification()),
            ],
        );

        $this->actingAs($user)
            ->get($verificationUrl)
            ->assertRedirect(route('dashboard'));

        $this->assertNotNull($user->fresh()->email_verified_at);

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Visit history')
            ->assertSee('Account information')
            ->assertSee('+1 555 123 4567')
            ->assertSee('No visits have been recorded yet.')
            ->assertDontSee($user->user_code);
        $this->assertSame(0, $user->visits()->count());

        $this->get(route('dashboard.book-visit.create'))
            ->assertOk()
            ->assertSee('Book your visit');
        $this->post('/dashboard/book-visit', ['user_code' => $user->user_code])
            ->assertRedirect('/dashboard');
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Visit history')
            ->assertDontSee($user->user_code);
        $this->assertSame(1, $user->visits()->count());
    }

    public function test_an_unverified_user_can_request_a_new_verification_email(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertRedirect()
            ->assertSessionHas('status');

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_login_requires_valid_credentials_and_logout_ends_the_session(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('correct-password'),
        ]);

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'correct-password'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_an_unverified_user_is_redirected_to_email_verification_after_login(): void
    {
        $user = User::factory()->unverified()->create([
            'password' => Hash::make('correct-password'),
        ]);

        $this->post('/login', ['email' => $user->email, 'password' => 'correct-password'])
            ->assertRedirect(route('dashboard'));

        $this->get('/dashboard')->assertRedirect(route('verification.notice'));
    }

    public function test_login_blocks_correct_credentials_after_five_failed_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'login-limit@example.com',
            'password' => Hash::make('correct-password'),
        ]);
        $throttleKey = Str::transliterate(Str::lower($user->email).'|127.0.0.1');
        RateLimiter::clear($throttleKey);

        foreach (range(1, 5) as $attempt) {
            $this->from('/login')
                ->post('/login', ['email' => $user->email, 'password' => 'wrong-password'])
                ->assertRedirect('/login')
                ->assertSessionHasErrors('email');
        }

        $this->assertTrue(RateLimiter::tooManyAttempts($throttleKey, 5));

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'correct-password'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_successful_login_clears_failed_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'login-clear@example.com',
            'password' => Hash::make('correct-password'),
        ]);
        $throttleKey = Str::transliterate(Str::lower($user->email).'|127.0.0.1');
        RateLimiter::clear($throttleKey);

        foreach (range(1, 4) as $attempt) {
            $this->from('/login')
                ->post('/login', ['email' => $user->email, 'password' => 'wrong-password'])
                ->assertRedirect('/login')
                ->assertSessionHasErrors('email');
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'correct-password'])
            ->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->assertSame(0, RateLimiter::attempts($throttleKey));
    }

    public function test_a_user_can_request_a_password_reset_link(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_a_user_can_reset_their_password_with_a_valid_token(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->post('/reset-password', [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-long-password',
            'password_confirmation' => 'new-long-password',
        ])->assertRedirect('/login')
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('new-long-password', $user->fresh()->password));
    }
}
