<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Song;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SvaraMultiRolePlatformTest extends TestCase
{
    public function test_1_pengunjung_berhasil_mendaftar()
    {
        Storage::fake('public');
        $username = 'visitor_' . rand(1000, 9999);
        $email = $username . '@example.com';

        $response = $this->post(route('pengunjung.register'), [
            'name'                  => 'Budi Pendengar',
            'username'              => $username,
            'email'                 => $email,
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'terms_accepted'        => '1',
        ]);

        $response->assertRedirect(route('pengunjung.profil'));
        $this->assertDatabaseHas('pendengar', [
            'email'    => $email,
            'username' => $username,
            'role'     => 'pengunjung',
        ]);
    }

    public function test_2_musisi_berhasil_mendaftar()
    {
        Storage::fake('public');
        $username = 'musisi_' . rand(1000, 9999);
        $email = $username . '@example.com';

        $response = $this->post(route('musisi.register'), [
            'name'                  => 'Citra Kirana',
            'stage_name'            => 'Citra & The Band',
            'username'              => $username,
            'email'                 => $email,
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'terms_accepted'        => '1',
            'bio'                   => 'Pencipta lagu indie akustik.',
            'location'              => 'Bandung',
        ]);

        $response->assertRedirect(route('musician.dashboard'));
        $this->assertDatabaseHas('pendengar', [
            'email'      => $email,
            'username'   => $username,
            'stage_name' => 'Citra & The Band',
            'role'       => 'musisi',
        ]);
        $this->assertDatabaseHas('musician_profiles', [
            'stage_name' => 'Citra & The Band',
            'bio'        => 'Pencipta lagu indie akustik.',
            'location'   => 'Bandung',
        ]);
    }

    public function test_3_pengunjung_dan_musisi_memperoleh_role_berbeda()
    {
        $pengunjung = User::where('role', 'pengunjung')->first();
        $musisi = User::whereIn('role', ['musisi', 'musician'])->first();

        $this->assertNotNull($pengunjung);
        $this->assertNotNull($musisi);
        $this->assertTrue($pengunjung->isPengunjung());
        $this->assertFalse($pengunjung->isMusician());
        $this->assertTrue($musisi->isMusician());
        $this->assertFalse($musisi->isPengunjung());
    }

    public function test_4_pengunjung_dapat_login_dan_mengubah_foto_profil()
    {
        Storage::fake('public');
        $pengunjung = User::where('role', 'pengunjung')->first();

        $loginRes = $this->post('/pengunjung/login', [
            'email'    => $pengunjung->email,
            'password' => 'password123',
        ]);
        $loginRes->assertRedirect(route('pengunjung.profil'));

        $avatar = UploadedFile::fake()->image('my_avatar.png', 400, 400);
        $updateRes = $this->actingAs($pengunjung)->put(route('pengunjung.profil.update'), [
            'name'     => 'Budi Updated',
            'username' => $pengunjung->username,
            'avatar'   => $avatar,
        ]);

        $updateRes->assertRedirect(route('pengunjung.profil'));
        $pengunjung->refresh();
        $this->assertEquals('Budi Updated', $pengunjung->name);
        $this->assertNotNull($pengunjung->avatar);
        Storage::disk('public')->assertExists($pengunjung->avatar);
    }

    public function test_5_musisi_dapat_login_dan_mengelola_karya()
    {
        Storage::fake('public');
        $musisi = User::whereIn('role', ['musisi', 'musician'])->with('musicianProfile')->first();

        $loginRes = $this->post('/musisi/login', [
            'email'    => $musisi->email,
            'password' => 'password',
        ]);
        $loginRes->assertRedirect(route('musician.dashboard'));

        $audio = UploadedFile::fake()->create('lagu.mp3', 2048, 'audio/mpeg');
        $cover = UploadedFile::fake()->image('cover.jpg', 500, 500);

        $submitRes = $this->actingAs($musisi)->post(route('musician.songs.store'), [
            'title'                 => 'Karya Baru Pengujian ' . rand(100, 999),
            'genre'                 => 'Acoustic',
            'description'           => 'Deskripsi karya lagu musisi.',
            'artist_name'           => $musisi->displayName,
            'license_type'          => 'Lisensi Publikasi Platform',
            'copyright_info'        => 'Original',
            'audio_file'            => $audio,
            'cover_file'            => $cover,
            'ownership_declaration' => '1',
            'terms_accepted'        => '1',
        ]);

        $submitRes->assertRedirect(route('musician.songs.index'));
        $this->assertDatabaseHas('songs', [
            'musician_profile_id' => $musisi->musicianProfile->musician_profile_id,
            'genre'               => 'Acoustic',
        ]);
    }

    public function test_6_pengunjung_tidak_dapat_mengakses_dashboard_musisi()
    {
        $pengunjung = User::where('role', 'pengunjung')->first();
        $response = $this->actingAs($pengunjung)->get(route('musician.dashboard'));
        $response->assertStatus(403);
    }

    public function test_7_musisi_tidak_dapat_mengakses_dashboard_admin()
    {
        $musisi = User::whereIn('role', ['musisi', 'musician'])->first();
        $response = $this->actingAs($musisi)->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_8_tidak_ada_registrasi_admin_untuk_publik()
    {
        $email = 'fake_admin_' . rand(1000, 9999) . '@example.com';
        $this->post('/register', [
            'name'                  => 'Fake Admin',
            'username'              => 'fakeadmin_' . rand(100, 999),
            'email'                 => $email,
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'role'                  => 'admin',
            'account_type'          => 'admin',
            'terms_accepted'        => '1',
        ]);

        $user = User::where('email', $email)->first();
        $this->assertNotNull($user);
        $this->assertNotEquals('admin', $user->role);
        $this->assertEquals('pengunjung', $user->role);
    }

    public function test_9_komentar_pengguna_login_menampilkan_nama_dan_foto_profil()
    {
        $pengunjung = User::where('role', 'pengunjung')->first();
        $song = Song::where('song_status', 'published')->first();

        $response = $this->actingAs($pengunjung)->post(route('songs.comment', $song->song_id), [
            'body' => 'Karya ini sangat luar biasa dan indah sekali!',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('comments', [
            'pengguna_id' => $pengunjung->pengguna_id,
            'song_id'     => $song->song_id,
            'content'     => 'Karya ini sangat luar biasa dan indah sekali!',
        ]);

        $comment = Comment::where('pengguna_id', $pengunjung->pengguna_id)->where('song_id', $song->song_id)->latest()->first();
        $this->assertEquals($pengunjung->displayName, $comment->author_name);
        $this->assertEquals($pengunjung->avatar_url, $comment->author_avatar_url);
    }

    public function test_10_komentar_guest_menampilkan_nama_samaran_dan_avatar_default()
    {
        $song = Song::where('song_status', 'published')->first();

        $response = $this->post(route('songs.comment', $song->song_id), [
            'guest_name' => 'Pendengar Rahasia',
            'body'       => 'Suka sekali dengan lagunya, salam dari penggemar!',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('comments', [
            'pengguna_id' => null,
            'guest_name'  => 'Pendengar Rahasia',
            'song_id'     => $song->song_id,
            'content'     => 'Suka sekali dengan lagunya, salam dari penggemar!',
        ]);

        $comment = Comment::where('guest_name', 'Pendengar Rahasia')->latest()->first();
        $this->assertEquals('Pendengar Rahasia', $comment->author_name);
        $this->assertStringContainsString('ui-avatars.com', $comment->author_avatar_url);
    }

    public function test_11_rating_guest_tetap_dapat_diberikan_tanpa_login()
    {
        $song = Song::where('song_status', 'published')->first();

        $response = $this->postJson(route('songs.rate', $song->song_id), [
            'score'      => 5,
            'guest_name' => 'Tamu Penikmat Musik',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'message'    => 'Rating berhasil disimpan.',
            'user_score' => 5,
            'is_guest'   => true,
        ]);
        $this->assertDatabaseHas('ratings', [
            'song_id'     => $song->song_id,
            'pengguna_id' => null,
            'score'       => 5,
            'guest_name'  => 'Tamu Penikmat Musik',
        ]);
    }

    public function test_12_rating_dan_komentar_tersimpan_dengan_identitas_sesuai()
    {
        $musisi = User::whereIn('role', ['musisi', 'musician'])->first();
        $song = Song::where('song_status', 'published')->first();

        $rateRes = $this->actingAs($musisi)->postJson(route('songs.rate', $song->song_id), [
            'score' => 4,
        ]);
        $rateRes->assertStatus(200);
        $this->assertDatabaseHas('ratings', [
            'pengguna_id' => $musisi->pengguna_id,
            'song_id'     => $song->song_id,
            'score'       => 4,
        ]);

        $commentRes = $this->actingAs($musisi)->post(route('songs.comment', $song->song_id), [
            'body' => 'Lagu rekan musisi yang sangat harmonis.',
        ]);
        $commentRes->assertSessionHasNoErrors();
        $this->assertDatabaseHas('comments', [
            'pengguna_id' => $musisi->pengguna_id,
            'song_id'     => $song->song_id,
            'content'     => 'Lagu rekan musisi yang sangat harmonis.',
        ]);
    }

    public function test_13_upload_foto_dengan_format_tidak_valid_ditolak()
    {
        $pengunjung = User::where('role', 'pengunjung')->first();
        $invalidFile = UploadedFile::fake()->create('virus.exe', 100, 'application/x-msdownload');

        $response = $this->actingAs($pengunjung)->put(route('pengunjung.profil.update'), [
            'name'     => $pengunjung->name,
            'username' => $pengunjung->username,
            'avatar'   => $invalidFile,
        ]);

        $response->assertSessionHasErrors('avatar');
    }

    public function test_14_pengguna_tidak_dapat_mengubah_profil_milik_pengguna_lain()
    {
        $user1 = User::where('role', 'pengunjung')->first();
        $user2 = User::whereIn('role', ['musisi', 'musician'])->first();

        $this->actingAs($user1)->put(route('pengunjung.profil.update'), [
            'name'     => 'My Own Name',
            'username' => 'myownusername_' . rand(100, 999),
        ]);

        $user2->refresh();
        $this->assertNotEquals('My Own Name', $user2->name);
    }
}
