<x-layouts.app title="Dashboard · Shiva Studio">
    <section>
        <div class="mb-10 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-primary">Dashboard</p>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-primary-dark">Welcome, {{ $user->name }}</h1>
                <p class="mt-3 text-muted">Review your account information and visit history.</p>
            </div>
            <a href="{{ route('dashboard.book-visit.create') }}" class="inline-flex items-center justify-center rounded-full bg-primary px-6 py-3 font-semibold text-white transition hover:bg-primary-dark">
                Book a visit
            </a>
        </div>

        <section aria-labelledby="account-information-heading" class="mb-8 rounded-[18px] border border-border bg-white p-6 shadow-soft">
            <h2 id="account-information-heading" class="mb-5 font-display text-lg font-semibold text-primary-dark">Account information</h2>
            <dl class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-muted">Name</dt>
                    <dd class="mt-1 font-medium text-ink">{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-muted">Email</dt>
                    <dd class="mt-1 break-all font-medium text-ink">{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-muted">Phone number</dt>
                    <dd class="mt-1 font-medium text-ink">{{ $user->phone }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-muted">Member since</dt>
                    <dd class="mt-1 font-medium text-ink">{{ $user->created_at->format('M j, Y') }}</dd>
                </div>
            </dl>
        </section>

        <section aria-label="Visit summary" class="mb-8 grid gap-4 sm:grid-cols-2">
            <article class="rounded-[18px] border border-border bg-white p-6 shadow-soft">
                <p class="text-xs font-medium uppercase tracking-wider text-muted">Total visits</p>
                <p class="mt-2 font-display text-3xl font-semibold text-primary-dark">{{ $visits->total() }}</p>
            </article>
            <article class="rounded-[18px] border border-border bg-white p-6 shadow-soft">
                <p class="text-xs font-medium uppercase tracking-wider text-muted">Latest visit</p>
                <p class="mt-2 font-medium text-primary-dark">{{ $latestVisit?->visited_at?->format('M j, Y · g:i A') ?? 'No visits yet' }}</p>
            </article>
        </section>

        <div class="overflow-hidden rounded-[18px] border border-border bg-white shadow-soft">
            <div class="flex items-center justify-between border-b border-border px-6 py-5">
                <div>
                    <h2 class="font-display text-lg font-semibold text-primary-dark">Visit history</h2>
                    <p class="mt-1 text-sm text-muted">Your booked visits, newest first.</p>
                </div>
                <span class="rounded-full bg-soft-pink px-3 py-1 text-sm font-medium text-primary-dark">{{ $visits->total() }} total</span>
            </div>

            @if ($visits->isEmpty())
                <p class="px-6 py-10 text-center text-sm text-muted">No visits have been recorded yet.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-cream text-xs uppercase tracking-wider text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">Visit</th>
                                <th scope="col" class="px-6 py-3 font-medium">Booked at</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($visits as $visit)
                                <tr>
                                    <td class="px-6 py-4 text-ink">{{ ($visits->currentPage() - 1) * $visits->perPage() + $loop->iteration }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-muted">{{ $visit->visited_at->format('M j, Y · g:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($visits->hasPages())
                    <div class="border-t border-border px-6 py-4">
                        {{ $visits->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-layouts.app>
