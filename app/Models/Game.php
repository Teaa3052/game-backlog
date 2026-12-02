<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'external_id', 'title', 'genre', 'platform', 'thumbnail', 'short_description', 'game_url', 'release_date',
    ];
}
