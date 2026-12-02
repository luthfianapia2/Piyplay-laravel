<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LinkClick extends Model
{
    protected $fillable = ['game_id', 'user_id', 'platform'];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}