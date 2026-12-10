<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BacklogEntryController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('backlog/index', [
            'entries' => $request->user()->backlogEntries()->with('game')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'game_id' => [
                'required',
                'integer',
                'exists:games,id',
            ],
        ]);

        $request->user()->backlogEntries()->firstOrCreate(['game_id' => $validated['game_id']]);

        return back();
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $entry = $request->user()->backlogEntries()->findOrFail($id);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:want_to_play,playing,completed,dropped',
            ],
        ]);

        $entry->update($validated);

        return back();
    }
}
