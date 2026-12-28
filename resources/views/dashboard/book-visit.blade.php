@extends('layouts.app')

@section('title', 'Book visit · Shiva Studio')

@section('content')
    <section class="mx-auto max-w-xl">
        <div class="mb-8">
            <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-primary">Visit booking</p>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-primary-dark">Book your visit</h1>
            <p class="mt-3 text-muted">Enter your six-digit visit code to record this visit. You can view it in your dashboard after booking.</p>
        </div>

        <form method="POST" action="{{ route('dashboard.book-visit') }}" class="space-y-5 rounded-[18px] border border-primary/15 bg-white p-6 shadow-soft sm:p-8">
            @csrf
            <div>
                <label for="user_code" class="mb-2 block text-sm font-medium text-ink">Six-digit booking code</label>
                <input id="user_code" name="user_code" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required autofocus
                    class="w-full rounded-lg border border-border bg-cream px-4 py-3 font-mono text-lg tracking-[0.3em] text-primary-dark outline-none transition placeholder:text-muted/50 focus:border-primary focus:ring-2 focus:ring-primary/10"
                    placeholder="000000">
            </div>
            <button type="submit" class="w-full rounded-full bg-primary px-4 py-3 font-semibold text-white transition hover:bg-primary-dark">
                Book visit
            </button>
        </form>
    </section>
@endsection
