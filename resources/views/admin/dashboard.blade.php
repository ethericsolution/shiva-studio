@extends('layouts.app', ['adminArea' => true])

@section('title', 'Admin dashboard · Shiva Studio')

@section('content')
    <section>
        <div class="mb-10">
            <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-primary">Administration</p>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-primary-dark">Admin dashboard</h1>
            <p class="mt-3 text-muted">Manage customer accounts and review recorded visits.</p>
        </div>

        <section aria-label="Site totals" class="mb-10 grid gap-4 sm:grid-cols-2">
            <a href="{{ route('admin.users.index') }}" class="rounded-[18px] border border-border bg-white p-6 shadow-soft transition hover:border-primary/40">
                <p class="text-xs font-medium uppercase tracking-wider text-muted">Total users</p>
                <p class="mt-2 font-display text-3xl font-semibold text-primary-dark">{{ $usersCount }}</p>
                <p class="mt-4 text-sm font-semibold text-primary">Open users</p>
            </a>
            <a href="{{ route('admin.visits.index') }}" class="rounded-[18px] border border-border bg-white p-6 shadow-soft transition hover:border-primary/40">
                <p class="text-xs font-medium uppercase tracking-wider text-muted">Total visits</p>
                <p class="mt-2 font-display text-3xl font-semibold text-primary-dark">{{ $visitsCount }}</p>
                <p class="mt-4 text-sm font-semibold text-primary">Open visits</p>
            </a>
        </section>
    </section>
@endsection
