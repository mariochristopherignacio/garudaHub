<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('q', ''));

        $projects = Project::with('client')
            ->withCount('bids')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->get();

        return view('projects.index', compact('projects', 'search'));
    }

    public function show(Project $project)
    {
        $project->load([
            'client',
            'bids' => function ($query) {
                $query->with('developer')
                    ->orderByDesc('is_winner')
                    ->orderBy('harga')
                    ->orderBy('id');
            }
        ]);

        return view('projects.show', compact('project'));
    }

    public function create(Request $request)
    {
        abort_unless($request->user()->role === 'klien', 403);

        return view('projects.create');
    }

    public function store(Request $request)
    {
        $user = $request->user();

        abort_unless($user && $user->role === 'klien', 403);

        $validated = $request->validate([
            'judul' => 'required|string|max:200',
            'deskripsi' => 'required|string|max:5000',
            'kategori' => 'required|string|max:50',
            'budget_min' => 'required|integer|min:0|max:999999999999',
            'budget_max' => 'required|integer|min:0|gte:budget_min|max:999999999999',
            'batas_lelang' => 'required|date|after_or_equal:today',
        ]);

        $user->projects()->create($validated);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proyek berhasil dipasang.');
    }
}
