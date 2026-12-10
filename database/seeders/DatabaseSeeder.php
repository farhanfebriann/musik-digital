<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            MusicianSeeder::class,
            PengunjungSeeder::class,
            SongSeeder::class,
            InteractionSeeder::class,
        ]);
    }
}
