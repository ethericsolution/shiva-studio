@extends('layouts.app')

@section('title', 'Verify your email · Shiva Studio')

@section('content')
    <section class="mx-auto max-w-xl">
        <div class="mb-8">
            <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-primary">Email verification</p>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-primary-dark">Verify your email address</h1>
            <p class="mt-3 text-muted">
                We sent a verification link to <strong class="font-semibold text-ink">{{ auth()->user()->email }}</strong>.
                Open the link in that email to finish setting up your account.
            </p>
        </div>

        <div class="rounded-[18px] border border-primary/15 bg-white p-6 shadow-soft sm:p-8">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-full bg-primary px-6 font-semibold text-white transition hover:bg-primary-dark sm:w-auto">
                    Resend verification email
                </button>
            </form>
        </div>
    </section>
@endsection
