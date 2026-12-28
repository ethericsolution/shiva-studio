<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function index(): View
    {
        return view('admin.visits.index', [
            'visits' => Visit::query()
                ->with('user:id,name,email')
                ->latest('visited_at')
                ->latest('id')
                ->paginate(15),
        ]);
    }
}
