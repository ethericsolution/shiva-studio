@extends('layouts.app')

@section('title', 'Choose a new password · Shiva Studio')

@section('content')
    <section class="mx-auto max-w-md">
        <div class="mb-8">
            <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-primary">Account recovery</p>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-primary-dark">Choose a new password</h1>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-5 rounded-[18px] border border-primary/15 bg-white p-6 shadow-soft sm:p-8">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-ink">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required
                    class="w-full rounded-lg border border-border bg-cream px-4 py-3 text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-ink">New password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required
                    class="w-full rounded-lg border border-border bg-cream px-4 py-3 text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-medium text-ink">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                    class="w-full rounded-lg border border-border bg-cream px-4 py-3 text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
            </div>
            <button type="submit" class="w-full rounded-full bg-primary px-4 py-3 font-semibold text-white transition hover:bg-primary-dark">
                Reset password
            </button>
        </form>
    </section>
@endsection
