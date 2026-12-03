<?php

namespace App\Console\Commands;

use App\Jobs\ImportGamesJob;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('games:import')]
#[Description('Import free-to-play games from the FreeToGame API')]

class ImportGames extends Command
{
    public function handle(): int
    {
        ImportGamesJob::dispatch();

        $this->info('Import job dispatched to the queue.');

        return self::SUCCESS;
    }
}
