<x-layouts.app title="User master · Shiva Studio" :admin-area="true">
    <section>
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-primary">Administration</p>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-primary-dark">User master</h1>
                <p class="mt-3 text-muted">Registered customer accounts.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-primary hover:text-primary-dark">Back to dashboard</a>
        </div>

        <section aria-labelledby="users-heading" class="overflow-hidden rounded-[18px] border border-border bg-white shadow-soft">
            <div class="flex items-center justify-between border-b border-border px-6 py-5">
                <h2 id="users-heading" class="font-display text-lg font-semibold text-primary-dark">Users</h2>
                <span class="rounded-full bg-soft-pink px-3 py-1 text-sm font-medium text-primary-dark">{{ $users->total() }} total</span>
            </div>

            @if ($users->isEmpty())
                <p class="px-6 py-10 text-center text-sm text-muted">No users have registered yet.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-cream text-xs uppercase tracking-wider text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">#</th>
                                <th scope="col" class="px-6 py-3 font-medium">Name</th>
                                <th scope="col" class="px-6 py-3 font-medium">Email</th>
                                <th scope="col" class="px-6 py-3 font-medium">Phone number</th>
                                <th scope="col" class="px-6 py-3 font-medium">User code</th>
                                <th scope="col" class="px-6 py-3 font-medium">Joined</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($users as $user)
                                <tr>
                                    <td class="px-6 py-4 text-ink">{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-ink">{{ $user->name }}</td>
                                    <td class="break-all px-6 py-4 text-muted">{{ $user->email }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-muted">{{ $user->phone ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 font-mono tracking-wider text-primary-dark">{{ $user->user_code }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-muted">{{ $user->created_at->format('M j, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($users->hasPages())
                    <div class="border-t border-border px-6 py-4">
                        {{ $users->links() }}
                    </div>
                @endif
            @endif
        </section>
    </section>
</x-layouts.app>
