<?php

use App\Http\Controllers\BacklogEntryController;
use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
    Route::get('games', [GameController::class, 'index'])->name('games.index');
    Route::post('backlog', [BacklogEntryController::class, 'store'])->name('backlog.store');
    Route::get('backlog', [BacklogEntryController::class, 'index'])->name('backlog.index');
});

require __DIR__.'/settings.php';
