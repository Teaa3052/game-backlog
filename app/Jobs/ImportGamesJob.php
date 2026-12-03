<?php

namespace App\Jobs;

use App\Models\Game;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ImportGamesJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $games = Http::get('https://www.freetogame.com/api/games')
            ->throw()
            ->json();

        foreach ($games as $game) {
            Game::updateOrCreate(
                ['external_id' => $game['id']],
                [
                    'title' => $game['title'],
                    'genre' => $game['genre'],
                    'platform' => $game['platform'],
                    'thumbnail' => $game['thumbnail'],
                    'short_description' => $game['short_description'],
                    'game_url' => $game['game_url'],
                    'release_date' => $game['release_date'],
                ]
            );
        }

        Log::info('Imported '.count($games).' games.');
    }
}
