<?php

namespace App\Console\Commands;

use App\Models\Game;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

#[Signature('games:import')]
#[Description('Import free-to-play games from the FreeToGame API')]

class ImportGames extends Command
{
    public function handle(): int
    {
        $response = Http::get('https://www.freetogame.com/api/games');

        if ($response->failed()) {
            $this->error('Could not fetch games from the API.');

            return self::FAILURE;
        }

        $games = $response->json();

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
        $this->info('Imported '.count($games).' games.');

        return self::SUCCESS;
    }
}
