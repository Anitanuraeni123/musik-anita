<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Playlist;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */

    public function run(): void
    {
        Playlist::insert([
            [
                'judul_lagu' => 'Hati-Hati di Jalan',
                'penyanyi' => 'Tulus',
                'genre' => 'Pop',
                'rating' => 5,
                'mood' => 'Sedih',
            ],
            [
                'judul_lagu' => 'Lover',
                'penyanyi' => 'Taylor Swift',
                'genre' => 'Pop',
                'rating' => 4,
                'mood' => 'Senang',
            ],
            [
                'judul_lagu' => 'Bohemian Rhapsody',
                'penyanyi' => 'Queen',
                'genre' => 'Rock',
                'rating' => 5,
                'mood' => 'Semangat',
            ],
            [
                'judul_lagu' => 'Nandemonaiya',
                'penyanyi' => 'Radwimps',
                'genre' => 'J-Pop',
                'rating' => 4,
                'mood' => 'Sedih',
            ],
            [
                'judul_lagu' => 'Shape of You',
                'penyanyi' => 'Ed Sheeran',
                'genre' => 'Pop',
                'rating' => 5,
                'mood' => 'Semangat',
            ],
        ]);
    }
}