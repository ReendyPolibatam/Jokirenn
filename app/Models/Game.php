<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'logo',
        'banner',
    ];

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}