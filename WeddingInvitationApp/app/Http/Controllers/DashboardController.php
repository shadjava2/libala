<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $invitations = $request->user()
            ->invitations()
            ->withCount('guests')
            ->latest()
            ->get();

        return view('dashboard', compact('invitations'));
    }
}
