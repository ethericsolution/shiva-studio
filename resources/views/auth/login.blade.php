@extends('layouts.app')

@section('title', 'Sign in · Shiva Studio')

@section('content')
    <section class="mx-auto max-w-md">
        <div class="mb-8">
            <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-primary">Welcome back</p>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-primary-dark">Sign in to your account</h1>
            <p class="mt-3 text-muted">Use your account to book visits and review your visit history.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5 rounded-[18px] border border-primary/15 bg-white p-6 shadow-soft sm:p-8">
            @csrf
            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-ink">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus
                    class="w-full rounded-lg border border-border bg-cream px-4 py-3 text-dark outline-none transition placeholder:text-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/10"
                    placeholder="you@example.com">
            </div>
            <div>
                <div class="mb-2 flex items-center justify-between gap-4">
                    <label for="password" class="block text-sm font-medium text-ink">Password</label>
                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-primary hover:text-primary-dark">Forgot password?</a>
                </div>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                    class="w-full rounded-lg border border-border bg-cream px-4 py-3 text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
            </div>
            <label class="flex items-center gap-3 text-sm text-muted">
                <input type="checkbox" name="remember" value="1" class="size-4 rounded border-border bg-cream text-primary focus:ring-primary">
                Remember me
            </label>
            <button type="submit" class="w-full rounded-full bg-primary px-4 py-3 font-semibold text-white transition hover:bg-primary-dark">
                Sign in
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-muted">
            New here?
            <a href="{{ route('register') }}" class="font-medium text-primary hover:text-primary-dark">Create an account</a>
        </p>
    </section>
@endsection
