# Game Backlog

A small full-stack app for keeping track of free-to-play games: browse a catalogue imported from the FreeToGame API and, as the next step, keep a personal backlog of games you want to play, are playing or have finished.

I built it to learn Laravel, coming from Node.js/Express.

![Games page](docs/screenshot-games.png)

## Stack

- Laravel 13 (PHP 8.5), Eloquent ORM
- Inertia.js, React 19, TypeScript
- Tailwind CSS
- SQLite locally
- Pest, PHPStan, Pint, ESLint and GitHub Actions for CI

## What it does

- **Authentication** (registration, login, email verification) from the Laravel React starter kit.
- **Game catalogue imported from the FreeToGame API** (416 games).
    - `php artisan games:import` dispatches a queued job, `ImportGamesJob`.
    - The job fetches the API with Laravel's HTTP client and saves games with `updateOrCreate`, so running it again updates existing games instead of creating duplicates.
    - The import is scheduled to run every day at 03:00 with the Laravel scheduler.
- **Games page** with pagination (24 games per page), a React page rendered through Inertia.
- **CI on every push:** formatting, linting, TypeScript, PHPStan and tests.

## Roadmap

- [ ] Personal backlog: status (want to play, playing, finished, dropped), rating and notes
- [ ] Event and listener that update stats when a game is marked as finished
- [ ] Filters by genre and platform, and search
- [ ] Feature tests for the import job and the backlog
- [ ] MySQL

## Running locally

Requirements: PHP 8.5, Composer, Node.js.

```bash
git clone https://github.com/Teaa3052/game-backlog.git
cd game-backlog
composer setup
composer run dev
```

`composer run dev` starts the web server, the queue worker and Vite. In a second terminal, import the games:

```bash
php artisan games:import
```

Open http://localhost:8000, register and go to `/games`. Locally, emails (such as the verification email) are written to `storage/logs/laravel.log` instead of being sent.

## Data source

Game data is provided by [FreeToGame](https://www.freetogame.com/) through its public API.
