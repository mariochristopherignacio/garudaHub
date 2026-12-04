<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $users = User::orderBy('id')->get();

        $projects = Project::with('client')
            ->withCount('bids')
            ->orderByDesc('id')
            ->get();

        return view('admin.index', compact('users', 'projects'));
    }

    public function updateRole(Request $request, User $user)
    {
        abort_unless($request->user()->role === 'admin', 403);

        abort_if($request->user()->id === $user->id, 403);

        $validated = $request->validate([
            'role' => 'required|in:klien,developer,admin',
        ]);

        $user->update($validated);

        return back()->with('success', 'Role pengguna berhasil diperbarui.');
    }

    public function destroyUser(Request $request, User $user)
    {
        abort_unless($request->user()->role === 'admin', 403);

        abort_if($request->user()->id === $user->id, 403);

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function destroyProject(Request $request, Project $project)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $project->delete();

        return back()->with('success', 'Proyek berhasil dihapus.');
    }
}
