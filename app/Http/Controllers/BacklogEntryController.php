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
}
