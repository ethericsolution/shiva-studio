<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookVisitRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();

        return view('dashboard.index', [
            'user' => $user,
            'visits' => $user->visits()->latest('visited_at')->paginate(15),
            'latestVisit' => $user->visits()->latest('visited_at')->first(),
        ]);
    }

    public function createBookVisit(): View
    {
        return view('dashboard.book-visit');
    }

    public function bookVisit(BookVisitRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if (! hash_equals((string) $user->user_code, $validated['user_code'])) {
            return back()->withErrors([
                'user_code' => 'That visit code is incorrect. Please try again.',
            ]);
        }

        $user->visits()->create([
            'visited_at' => now(),
        ]);

        return redirect()->route('dashboard');
    }
}
