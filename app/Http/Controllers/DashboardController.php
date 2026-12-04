<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.index');
        }

        if ($user->role === 'klien') {
            $projects = $user->projects()
                ->withCount('bids')
                ->latest('id')
                ->get();

            return view('dashboard', compact('projects'));
        }

        if ($user->role === 'developer') {
            $bids = $user->bids()
                ->with(['project.client'])
                ->latest('id')
                ->get();

            return view('dashboard', compact('bids'));
        }

        abort(403);
    }
}
