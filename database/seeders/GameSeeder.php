<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        Game::insert([
            [
                'name' => 'Genshin Impact',
                'slug' => 'genshin-impact',
            ],
            [
                'name' => 'Honkai Star Rail',
                'slug' => 'honkai-star-rail',
            ],
            [
                'name' => 'Zenless Zone Zero',
                'slug' => 'zenless-zone-zero',
            ],
            [
                'name' => 'Wuthering Waves',
                'slug' => 'wuthering-waves',
            ],
        ]);
    }
}