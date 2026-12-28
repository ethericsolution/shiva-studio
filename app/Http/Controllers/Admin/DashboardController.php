<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Visit;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function show(): View
    {
        return view('admin.dashboard', [
            'usersCount' => User::query()->count(),
            'visitsCount' => Visit::query()->count(),
        ]);
    }
}
