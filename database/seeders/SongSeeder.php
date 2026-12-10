<?php

namespace Database\Seeders;

use App\Models\LicenseTransaction;
use App\Models\Song;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SongSeeder extends Seeder
{
    public function run(): void
    {
        $admin  = User::where('role', 'admin')->first();
        $arjuna = User::where('email', 'arjuna@svara.test')->with('musicianProfile')->first();
        $dewi   = User::where('email', 'dewi@svara.test')->with('musicianProfile')->first();
        $reza   = User::where('email', 'reza@svara.test')->with('musicianProfile')->first();
        $sari   = User::where('email', 'sari@svara.test')->with('musicianProfile')->first();
        $bimo   = User::where('email', 'bimo@svara.test')->with('musicianProfile')->first();

        $songs = [
            ['title' => 'Rindu yang Tertinggal',  'genre' => 'Pop',       'user' => $arjuna, 'status' => 'published',         'rating' => 4.5],
            ['title' => 'Fajar Baru',              'genre' => 'Acoustic',  'user' => $dewi,   'status' => 'published',         'rating' => 4.2],
            ['title' => 'Malam Penuh Bintang',     'genre' => 'Jazz',      'user' => $reza,   'status' => 'published',         'rating' => 4.8],
            ['title' => 'Harapan Abadi',           'genre' => 'Indie',     'user' => $sari,   'status' => 'published',         'rating' => 4.0],
            ['title' => 'Perjalanan Panjang',      'genre' => 'Folk',      'user' => $bimo,   'status' => 'published',         'rating' => 4.3],
            ['title' => 'Hujan Senja',             'genre' => 'R&B',       'user' => $arjuna, 'status' => 'published',         'rating' => 4.7],
            ['title' => 'Cahaya Jiwa',             'genre' => 'Pop',       'user' => $dewi,   'status' => 'published',         'rating' => 3.9],
            ['title' => 'Batas Cakrawala',         'genre' => 'Electronic','user' => $reza,   'status' => 'published',         'rating' => 4.1],
            ['title' => 'Dalam Sunyi',             'genre' => 'Acoustic',  'user' => $sari,   'status' => 'pending_review',    'rating' => null],
            ['title' => 'Langit Sore',             'genre' => 'Jazz',      'user' => $bimo,   'status' => 'pending_review',    'rating' => null],
            ['title' => 'Kenangan Manis',          'genre' => 'Pop',       'user' => $arjuna, 'status' => 'pending_review',    'rating' => null],
            ['title' => 'Serpihan Mimpi',          'genre' => 'Indie',     'user' => $dewi,   'status' => 'rejected',          'rating' => null],
            ['title' => 'Badai Berlalu',           'genre' => 'Rock',      'user' => $reza,   'status' => 'rejected',          'rating' => null],
            ['title' => 'Mekar di Musim Semi',     'genre' => 'Folk',      'user' => $sari,   'status' => 'revision_required', 'rating' => null],
            ['title' => 'Selaksa Rindu',           'genre' => 'R&B',       'user' => $bimo,   'status' => 'revision_required', 'rating' => null],
        ];

        foreach ($songs as $data) {
            if (!$data['user'] || !$data['user']->musicianProfile) continue;

            $baseSlug = Str::slug($data['title']);
            $slug     = $baseSlug;
            $i        = 1;
            while (Song::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $i++;
            }

            $profileId = $data['user']->musicianProfile->musician_profile_id;

            DB::transaction(function () use ($data, $slug, $admin, $profileId) {
                $song = Song::create([
                    'musician_profile_id'   => $profileId,
                    'title'                 => $data['title'],
                    'slug'                  => $slug,
                    'genre'                 => $data['genre'],
                    'release_year'          => (int) date('Y'),
                    'description'           => 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.',
                    'artist_name'           => $data['user']->name,
                    'audio_path'            => 'songs/audio/demo_song.mp3',
                    'cover_path'            => null,
                    'song_status'           => $data['status'],
                    'license_type'          => 'Lisensi Publikasi Platform',
                    'ownership_declaration' => true,
                    'terms_accepted'        => true,
                    'copyright_info'        => 'Karya original milik ' . $data['user']->name . '. Semua hak cipta dilindungi.',
                    'average_rating'        => $data['rating'],
                    'plays_count'           => $data['status'] === 'published' ? rand(100, 5000) : 0,
                ]);

                if ($data['status'] === 'published') {
                    $reviewedAt = now()->subDays(rand(1, 30));
                    LicenseTransaction::create([
                        'musician_profile_id' => $profileId,
                        'song_id'             => $song->song_id,
                        'pengguna_id'         => $admin?->pengguna_id,
                        'agreement_type'      => 'publication_license',
                        'license_status'      => 'approved',
                        'agreed_at'           => $reviewedAt->copy()->subHours(2),
                        'reviewed_at'         => $reviewedAt,
                        'issued_at'           => $reviewedAt,
                        'certificate_number'  => LicenseTransaction::generateCertificateNumber(),
                        'admin_notes'         => 'Lagu memenuhi standar kualitas platform Svara.',
                    ]);
                } elseif ($data['status'] === 'pending_review') {
                    LicenseTransaction::create([
                        'musician_profile_id' => $profileId,
                        'song_id'             => $song->song_id,
                        'agreement_type'      => 'publication_license',
                        'license_status'      => 'submitted',
                        'agreed_at'           => now(),
                    ]);
                } elseif ($data['status'] === 'rejected') {
                    $reasons = [
                        'Informasi kepemilikan karya belum lengkap. Mohon sertakan bukti kepemilikan yang valid.',
                        'Metadata lagu tidak sesuai standar platform. File audio memerlukan kualitas minimum 128kbps.',
                    ];
                    $reviewedAt = now()->subDays(rand(1, 10));
                    LicenseTransaction::create([
                        'musician_profile_id' => $profileId,
                        'song_id'             => $song->song_id,
                        'pengguna_id'         => $admin?->pengguna_id,
                        'agreement_type'      => 'publication_license',
                        'license_status'      => 'rejected',
                        'agreed_at'           => $reviewedAt->copy()->subHours(2),
                        'reviewed_at'         => $reviewedAt,
                        'admin_notes'         => $reasons[array_rand($reasons)],
                    ]);
                } elseif ($data['status'] === 'revision_required') {
                    $notes = [
                        'Harap perbaiki informasi pencipta lagu dan sertakan nomor ISRC jika tersedia.',
                        'Deskripsi lagu terlalu singkat. Mohon tambahkan informasi lebih lengkap tentang karya ini.',
                    ];
                    $reviewedAt = now()->subDays(rand(1, 7));
                    LicenseTransaction::create([
                        'musician_profile_id' => $profileId,
                        'song_id'             => $song->song_id,
                        'pengguna_id'         => $admin?->pengguna_id,
                        'agreement_type'      => 'publication_license',
                        'license_status'      => 'revision_required',
                        'agreed_at'           => $reviewedAt->copy()->subHours(2),
                        'reviewed_at'         => $reviewedAt,
                        'admin_notes'         => $notes[array_rand($notes)],
                    ]);
                }
            });
        }
    }
}
