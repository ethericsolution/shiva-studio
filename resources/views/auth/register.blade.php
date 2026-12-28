<x-layouts.app title="Create account · Shiva Studio">
    <section class="mx-auto max-w-md">
        <div class="mb-8">
            <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-primary">Get started</p>
            <h1 class="font-display text-3xl font-semibold tracking-tight text-primary-dark">Create your account</h1>
            <p class="mt-3 text-muted">We’ll send a verification link to your email after you create your account.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5 rounded-[18px] border border-primary/15 bg-white p-6 shadow-soft sm:p-8">
            @csrf
            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-ink">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus
                    class="w-full rounded-lg border border-border bg-cream px-4 py-3 text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
            </div>
            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-ink">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                    class="w-full rounded-lg border border-border bg-cream px-4 py-3 text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
            </div>
            <div>
                <label for="phone" class="mb-2 block text-sm font-medium text-ink">Phone number</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" required maxlength="30"
                    class="w-full rounded-lg border border-border bg-cream px-4 py-3 text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-ink">Password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required
                    class="w-full rounded-lg border border-border bg-cream px-4 py-3 text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-medium text-ink">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                    class="w-full rounded-lg border border-border bg-cream px-4 py-3 text-dark outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/10">
            </div>
            <button type="submit" class="w-full rounded-full bg-primary px-4 py-3 font-semibold text-white transition hover:bg-primary-dark">
                Create account
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-muted">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-primary hover:text-primary-dark">Sign in</a>
        </p>
    </section>
</x-layouts.app>
