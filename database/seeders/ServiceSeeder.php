<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $genshin = Game::where('slug', 'genshin-impact')->first();
        $hsr = Game::where('slug', 'honkai-star-rail')->first();
        $zzz = Game::where('slug', 'zenless-zone-zero')->first();
        $wuwa = Game::where('slug', 'wuthering-waves')->first();

        Service::insert([

            // GENSHIN
            [
                'game_id' => $genshin->id,
                'title' => 'Spiral Abyss Full Clear',
                'slug' => 'spiral-abyss-full-clear',
                'description' => 'Clear Floor 9-12',
                'price' => 25000,
                'featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'game_id' => $genshin->id,
                'title' => 'Exploration 100%',
                'slug' => 'exploration-100',
                'description' => 'Exploration semua region',
                'price' => 50000,
                'featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // HSR
            [
                'game_id' => $hsr->id,
                'title' => 'Memory of Chaos',
                'slug' => 'memory-of-chaos',
                'description' => 'Clear MoC sampai maksimal',
                'price' => 30000,
                'featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'game_id' => $hsr->id,
                'title' => 'Pure Fiction',
                'slug' => 'pure-fiction',
                'description' => 'Full Clear Pure Fiction',
                'price' => 30000,
                'featured' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ZZZ
            [
                'game_id' => $zzz->id,
                'title' => 'Shiyu Defense',
                'slug' => 'shiyu-defense',
                'description' => 'Clear Shiyu Defense',
                'price' => 25000,
                'featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'game_id' => $zzz->id,
                'title' => 'Weekly Farming',
                'slug' => 'weekly-farming',
                'description' => 'Farm material mingguan',
                'price' => 20000,
                'featured' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // WUWA
            [
                'game_id' => $wuwa->id,
                'title' => 'Tower of Adversity',
                'slug' => 'tower-of-adversity',
                'description' => 'Clear Tower of Adversity',
                'price' => 30000,
                'featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'game_id' => $wuwa->id,
                'title' => 'Exploration 100%',
                'slug' => 'wuwa-exploration-100',
                'description' => 'Exploration seluruh map',
                'price' => 60000,
                'featured' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}