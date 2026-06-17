<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'game_id',
        'title',
        'slug',
        'description',
        'price',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}