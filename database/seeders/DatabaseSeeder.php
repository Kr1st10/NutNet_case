<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            [
                'email' => 'test@example.com',
            ],
            [
                'name' => 'Test User',
                'password' => 'password',
            ],
        );

        collect([
            [
                'title' => 'Discovery',
                'artist' => 'Daft Punk',
                'description' => 'French house album with a bright electronic sound and several iconic singles.',
                'cover_url' => 'https://lastfm.freetls.fastly.net/i/u/300x300/5e56af7b1ac24218caa2bb7936556524.png',
            ],
            [
                'title' => 'Rumours',
                'artist' => 'Fleetwood Mac',
                'description' => 'Classic rock album built around tight songwriting, layered harmonies, and studio polish.',
                'cover_url' => 'https://lastfm.freetls.fastly.net/i/u/300x300/8d4f799f1c8e43e2c17826dfec353f64.png',
            ],
            [
                'title' => 'In Rainbows',
                'artist' => 'Radiohead',
                'description' => 'Warm and intimate record that mixes art rock, electronics, and subtle groove.',
                'cover_url' => 'https://lastfm.freetls.fastly.net/i/u/300x300/c2f5ef5f1f4c4bb698b94dd3db5a6b50.png',
            ],
        ])->each(function (array $albumData): void {
            Album::query()->firstOrCreate(
                ['title' => $albumData['title']],
                $albumData,
            );
        });
    }
}
