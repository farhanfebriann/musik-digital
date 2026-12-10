<?php

namespace Database\Seeders;

use App\Models\MusicianProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MusicianSeeder extends Seeder
{
    public function run(): void
    {
        $musicians = [
            [
                'name'     => 'Arjuna Pratama',
                'email'    => 'arjuna@svara.test',
                'location' => 'Jakarta',
                'bio'      => 'Musisi indie folk asal Jakarta. Terinspirasi dari alam dan kehidupan sehari-hari.',
            ],
            [
                'name'     => 'Dewi Kusuma',
                'email'    => 'dewi@svara.test',
                'location' => 'Bandung',
                'bio'      => 'Singer-songwriter dengan sentuhan akustik dan jazz. Berkarya sejak 2018.',
            ],
            [
                'name'     => 'Reza Mahendra',
                'email'    => 'reza@svara.test',
                'location' => 'Surabaya',
                'bio'      => 'Musisi elektronik dan jazz fusion. Menggabungkan teknologi dan tradisi.',
            ],
            [
                'name'     => 'Sari Indah',
                'email'    => 'sari@svara.test',
                'location' => 'Yogyakarta',
                'bio'      => 'Penyanyi indie dengan lirik puitis dan melodi yang menyentuh hati.',
            ],
            [
                'name'     => 'Bimo Wicaksono',
                'email'    => 'bimo@svara.test',
                'location' => 'Medan',
                'bio'      => 'Musisi R&B dan folk dengan pengaruh musik tradisional Sumatera.',
            ],
        ];

        foreach ($musicians as $data) {
            $username = explode('@', $data['email'])[0];
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'       => $data['name'],
                    'stage_name' => $data['name'],
                    'username'   => $username,
                    'password'   => Hash::make('password'),
                    'role'       => 'musisi',
                ]
            );

            MusicianProfile::firstOrCreate(
                ['pengguna_id' => $user->pengguna_id],
                [
                    'stage_name' => $data['name'],
                    'bio'        => $data['bio'],
                    'location'   => $data['location'],
                ]
            );
        }
    }
}
