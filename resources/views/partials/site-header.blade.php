@php($isLanding = $landing ?? false)

<header @class([
    'absolute inset-x-0 top-0 z-20' => $isLanding,
    'relative z-20 border-b border-border bg-cream' => ! $isLanding,
]) x-data="{ mobileMenuOpen: false }">
    <div class="mx-auto flex w-[min(1120px,92%)] items-center justify-between gap-3 py-4 sm:py-6">
        <a href="{{ url('/') }}" class="shrink-0" aria-label="Shiva Studio home">
            <img src="{{ asset('logo.jpeg') }}" alt="Shiva Studio logo" class="h-12 w-auto sm:h-14">
        </a>

        <nav class="hidden items-center gap-8 text-[0.9rem] font-semibold text-ink lg:flex" aria-label="Main navigation">
            <a href="{{ url('/#about') }}" class="transition-colors hover:text-primary">About</a>
            <a href="{{ url('/#services') }}" class="transition-colors hover:text-primary">Services</a>
            <a href="{{ url('/#prices') }}" class="transition-colors hover:text-primary">Prices</a>
            <a href="{{ url('/#gallery') }}" class="transition-colors hover:text-primary">Gallery</a>
            <a href="{{ url('/#contact') }}" class="transition-colors hover:text-primary">Contact</a>
        </nav>

        <div class="flex items-center gap-2">
            @if ($adminArea ?? false)
                @auth('admin')
                    <a href="{{ route('admin.dashboard') }}" class="hidden text-sm font-semibold text-primary-dark transition-colors hover:text-primary sm:inline">Admin dashboard</a>
                    <a href="{{ route('admin.users.index') }}" class="hidden text-sm font-semibold text-primary-dark transition-colors hover:text-primary sm:inline">Users</a>
                    <a href="{{ route('admin.visits.index') }}" class="hidden text-sm font-semibold text-primary-dark transition-colors hover:text-primary sm:inline">Visits</a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="hidden sm:block">
                        @csrf
                        <button class="rounded-full border border-primary/30 px-4 py-2 text-sm font-semibold text-primary-dark transition hover:bg-soft-pink" type="submit">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('admin.login') }}" class="hidden text-sm font-semibold text-primary-dark transition-colors hover:text-primary sm:inline">Admin sign in</a>
                @endauth
            @else
                @auth
                    <a href="{{ route('dashboard') }}" class="hidden text-sm font-semibold text-primary-dark transition-colors hover:text-primary sm:inline">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                        @csrf
                        <button class="rounded-full border border-primary/30 px-4 py-2 text-sm font-semibold text-primary-dark transition hover:bg-soft-pink" type="submit">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hidden text-sm font-semibold text-primary-dark transition-colors hover:text-primary sm:inline">Sign in</a>
                @endauth
                <a href="{{ url('/#contact') }}" class="inline-flex min-h-11 items-center justify-center rounded-full bg-primary px-4 text-sm font-bold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-primary-dark sm:min-h-[50px] sm:px-6 sm:text-[0.92rem]">
                    Book Now
                </a>
            @endif
            <button id="menu-toggle" class="inline-flex size-11 items-center justify-center rounded-full border border-primary/20 bg-white/80 text-xl text-primary-dark lg:hidden" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="mobile-nav" :aria-label="mobileMenuOpen ? 'Close navigation' : 'Open navigation'" :aria-expanded="mobileMenuOpen.toString()" @click="mobileMenuOpen = !mobileMenuOpen">
                <span x-text="mobileMenuOpen ? '✕' : '☰'">☰</span>
            </button>
        </div>
    </div>

    <nav id="mobile-nav" class="mx-auto w-[min(1120px,92%)] rounded-2xl border border-border bg-white/95 p-3 shadow-lift backdrop-blur lg:hidden" aria-label="Mobile navigation" x-cloak x-show="mobileMenuOpen" x-transition>
        <a href="{{ url('/#about') }}" class="block rounded-xl px-4 py-3 font-semibold text-ink hover:bg-soft-pink hover:text-primary" @click="mobileMenuOpen = false">About</a>
        <a href="{{ url('/#services') }}" class="block rounded-xl px-4 py-3 font-semibold text-ink hover:bg-soft-pink hover:text-primary" @click="mobileMenuOpen = false">Services</a>
        <a href="{{ url('/#prices') }}" class="block rounded-xl px-4 py-3 font-semibold text-ink hover:bg-soft-pink hover:text-primary" @click="mobileMenuOpen = false">Prices</a>
        <a href="{{ url('/#gallery') }}" class="block rounded-xl px-4 py-3 font-semibold text-ink hover:bg-soft-pink hover:text-primary" @click="mobileMenuOpen = false">Gallery</a>
        <a href="{{ url('/#contact') }}" class="block rounded-xl px-4 py-3 font-semibold text-ink hover:bg-soft-pink hover:text-primary" @click="mobileMenuOpen = false">Contact</a>
        @if ($adminArea ?? false)
            @auth('admin')
                <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-4 py-3 font-semibold text-ink hover:bg-soft-pink hover:text-primary">Admin dashboard</a>
                <a href="{{ route('admin.users.index') }}" class="block rounded-xl px-4 py-3 font-semibold text-ink hover:bg-soft-pink hover:text-primary">Users</a>
                <a href="{{ route('admin.visits.index') }}" class="block rounded-xl px-4 py-3 font-semibold text-ink hover:bg-soft-pink hover:text-primary">Visits</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="block w-full rounded-xl px-4 py-3 text-left font-semibold text-ink hover:bg-soft-pink hover:text-primary" type="submit">Sign out</button>
                </form>
            @else
                <a href="{{ route('admin.login') }}" class="block rounded-xl px-4 py-3 font-semibold text-ink hover:bg-soft-pink hover:text-primary">Admin sign in</a>
            @endauth
        @else
            @auth
                <a href="{{ route('dashboard') }}" class="block rounded-xl px-4 py-3 font-semibold text-ink hover:bg-soft-pink hover:text-primary">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="block w-full rounded-xl px-4 py-3 text-left font-semibold text-ink hover:bg-soft-pink hover:text-primary" type="submit">Sign out</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block rounded-xl px-4 py-3 font-semibold text-ink hover:bg-soft-pink hover:text-primary">Sign in</a>
                <a href="{{ route('register') }}" class="block rounded-xl px-4 py-3 font-semibold text-ink hover:bg-soft-pink hover:text-primary">Create an account</a>
            @endauth
        @endif
    </nav>
</header>
