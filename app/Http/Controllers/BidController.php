<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BidController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $user = $request->user();

        abort_unless($user && $user->role === 'developer', 403);

        if (
            $project->status !== 'terbuka' ||
            $project->batas_lelang->toDateString() < now()->toDateString()
        ) {
            abort(403, 'Proyek sudah ditutup.');
        }

        $validated = $request->validate([
            'harga' => 'required|integer|min:1|max:999999999999',
            'durasi' => 'required|integer|min:1|max:3650',
            'proposal' => 'required|string|max:5000',
        ]);

        if ($project->bids()->where('developer_id', $user->id)->exists()) {
            throw ValidationException::withMessages([
                'harga' => 'Kamu sudah mengajukan penawaran untuk proyek ini.',
            ]);
        }

        $project->bids()->create([
            'developer_id' => $user->id,
            'harga' => $validated['harga'],
            'durasi' => $validated['durasi'],
            'proposal' => $validated['proposal'],
        ]);

        return back()->with('success', 'Penawaran berhasil dikirim.');
    }

    public function pick(Request $request, Bid $bid)
    {
        $user = $request->user();
        $project = $bid->project;

        abort_unless(
            $user &&
            $user->role === 'klien' &&
            $project->client_id === $user->id,
            403
        );

        DB::transaction(function () use ($project, $bid) {
            $lockedProject = Project::whereKey($project->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedProject->status !== 'terbuka' ||
                $lockedProject->batas_lelang->toDateString() < now()->toDateString()
            ) {
                abort(403, 'Proyek sudah ditutup.');
            }

            $lockedProject->bids()->update([
                'is_winner' => false,
            ]);

            $bid->update([
                'is_winner' => true,
            ]);

            $lockedProject->update([
                'status' => 'ditutup',
            ]);
        });

        return back()->with('success', 'Pemenang bid berhasil dipilih.');
    }
}
