@extends('layouts.app', ['adminArea' => true])

@section('title', 'Admin sign in · Shiva Studio')

@section('content')
    <section class="mx-auto max-w-md">
        <div class="mb-8">
            <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-primary">Administrator access</p>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-primary-dark">Admin sign in</h1>
            <p class="mt-3 text-muted">Sign in to review users and recorded visits.</p>
        </div>

        <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5 rounded-[18px] border border-primary/15 bg-white p-6 shadow-soft sm:p-8">
            @csrf
            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-ink">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus
                    class="w-full rounded-lg border border-border bg-cream px-4 py-3 text-dark outline-none transition placeholder:text-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/10"
                    placeholder="admin@example.com">
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-ink">Password</label>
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
    </section>
@endsection
