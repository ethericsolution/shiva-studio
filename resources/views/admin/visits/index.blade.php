@extends('layouts.app', ['adminArea' => true])

@section('title', 'Visit master · Shiva Studio')

@section('content')
    <section>
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-primary">Administration</p>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-primary-dark">Visit master</h1>
                <p class="mt-3 text-muted">Recorded visits, newest first.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-primary hover:text-primary-dark">Back to dashboard</a>
        </div>

        <section aria-labelledby="visits-heading" class="overflow-hidden rounded-[18px] border border-border bg-white shadow-soft">
            <div class="flex items-center justify-between border-b border-border px-6 py-5">
                <h2 id="visits-heading" class="font-display text-lg font-semibold text-primary-dark">Visits</h2>
                <span class="rounded-full bg-soft-pink px-3 py-1 text-sm font-medium text-primary-dark">{{ $visits->total() }} total</span>
            </div>

            @if ($visits->isEmpty())
                <p class="px-6 py-10 text-center text-sm text-muted">No visits have been recorded yet.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-cream text-xs uppercase tracking-wider text-muted">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium">#</th>
                                <th scope="col" class="px-6 py-3 font-medium">User</th>
                                <th scope="col" class="px-6 py-3 font-medium">Email</th>
                                <th scope="col" class="px-6 py-3 font-medium">Visited at</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($visits as $visit)
                                <tr>
                                    <td class="px-6 py-4 text-ink">{{ ($visits->currentPage() - 1) * $visits->perPage() + $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-ink">{{ $visit->user->name }}</td>
                                    <td class="break-all px-6 py-4 text-muted">{{ $visit->user->email }}</td>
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
        </section>
    </section>
@endsection
