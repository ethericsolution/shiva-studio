@extends('layouts.app')

@section('title', 'Reset password · Shiva Studio')

@section('content')
    <section class="mx-auto max-w-md">
        <div class="mb-8">
            <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-primary">Account recovery</p>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-primary-dark">Reset your password</h1>
            <p class="mt-3 text-muted">Enter your email and we’ll send a password reset link if the account exists.</p>
        </div>

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5 rounded-[18px] border border-primary/15 bg-white p-6 shadow-soft sm:p-8">
            @csrf
            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-ink">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus
                    class="w-full rounded-lg border border-border bg-cream px-4 py-3 text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
            </div>
            <button type="submit" class="w-full rounded-full bg-primary px-4 py-3 font-semibold text-white transition hover:bg-primary-dark">
                Send reset link
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-muted">
            <a href="{{ route('login') }}" class="font-medium text-primary hover:text-primary-dark">Back to sign in</a>
        </p>
    </section>
@endsection
