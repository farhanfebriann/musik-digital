<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PengunjungSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'budi@svara.test'],
            [
                'name'     => 'Budi Penikmat Musik',
                'username' => 'budipendengar',
                'password' => Hash::make('password'),
                'role'     => 'pengunjung',
            ]
        );
    }
}
