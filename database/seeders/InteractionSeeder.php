<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Rating;
use App\Models\Song;
use App\Models\User;
use Illuminate\Database\Seeder;

class InteractionSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::whereIn('role', ['musisi', 'musician'])->get();
        $publishedSongs = Song::where('song_status', 'published')->get();

        $sampleComments = [
            'Melodi yang sangat menenangkan dan aransemen musiknya rapi sekali!',
            'Liriknya relate banget sama kehidupan. Sukses terus berkarya!',
            'Vokalnya luar biasa berkarakter, salah satu karya favorit di Svara.',
            'Harmonisasi instrumen sangat apik. Produksi audio berkualitas tinggi.',
            'Suka banget bagian reff-nya, bikin terngiang-ngiang seharian!',
            'Karya lokal yang membanggakan, terus rilis lagu-lagu inspiratif seperti ini!'
        ];

        foreach ($publishedSongs as $song) {
            if ($users->isEmpty()) break;

            $ratedUsers = $users->random(min(4, $users->count()));
            foreach ($ratedUsers as $user) {
                Rating::updateOrCreate(
                    ['pengguna_id' => $user->pengguna_id, 'song_id' => $song->song_id],
                    ['score' => rand(4, 5)]
                );
            }

            $commentUsers = $users->random(min(2, $users->count()));
            foreach ($commentUsers as $user) {
                Comment::create([
                    'pengguna_id' => $user->pengguna_id,
                    'song_id'     => $song->song_id,
                    'content'     => $sampleComments[array_rand($sampleComments)],
                    'is_approved' => true,
                    'created_at'  => now()->subHours(rand(2, 48)),
                ]);
            }

            $avg = Rating::where('song_id', $song->song_id)->avg('score');
            $song->update(['average_rating' => round($avg, 2)]);
        }
    }
}
