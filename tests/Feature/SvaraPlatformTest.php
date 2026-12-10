<?php

namespace Tests\Feature;

use App\Models\Song;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SvaraPlatformTest extends TestCase
{
    public function test_guest_can_view_homepage_and_explore()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('SVARA');
        $response->assertSee('Karya Musikmu');

        $responseExplore = $this->get('/explore');
        $responseExplore->assertStatus(200);
    }

    public function test_published_song_can_be_viewed_by_guest()
    {
        $song = Song::where('song_status', 'published')->first();
        if ($song) {
            $response = $this->get(route('songs.show', $song->slug));
            $response->assertStatus(200);
            $response->assertSee($song->title);
        }
    }

    public function test_guest_cannot_access_musician_or_admin_dashboard()
    {
        $this->get('/musician/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_musician_cannot_access_admin_portal()
    {
        $musician = User::whereIn('role', ['musisi', 'musician'])->first();
        $response = $this->actingAs($musician)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_admin_can_access_admin_dashboard()
    {
        $admin = User::where('role', 'admin')->first();
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Kurasi');
    }

    public function test_public_registration_forces_musician_role()
    {
        $email = 'newmusician_' . rand(1000, 9999) . '@example.com';
        $response = $this->post(route('musisi.register'), [
            'name'                  => 'Test Musisi',
            'stage_name'            => 'Test Band',
            'username'              => 'testmusisi_' . rand(100, 999),
            'email'                 => $email,
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'terms_accepted'        => '1',
            'role'                  => 'admin',
        ]);

        $response->assertRedirect(route('musician.dashboard'));
        $user = User::where('email', $email)->first();
        $this->assertNotNull($user);
        $this->assertEquals('musisi', $user->role);
    }

    public function test_musician_can_submit_song_and_creates_license_transaction()
    {
        Storage::fake('public');
        $musician = User::whereIn('role', ['musisi', 'musician'])->with('musicianProfile')->first();

        $audio = UploadedFile::fake()->create('sample.mp3', 2048, 'audio/mpeg');
        $cover = UploadedFile::fake()->image('cover.jpg', 600, 600);

        $response = $this->actingAs($musician)->post(route('musician.songs.store'), [
            'title'                 => 'Karya Baru Musisi ' . rand(100, 999),
            'genre'                 => 'Indie',
            'description'           => 'Lagu pengujian fitur upload dan transaksi.',
            'artist_name'           => $musician->displayName,
            'license_type'          => 'Lisensi Publikasi Platform',
            'copyright_info'        => 'Original dibuat sendiri.',
            'audio_file'            => $audio,
            'cover_file'            => $cover,
            'ownership_declaration' => '1',
            'terms_accepted'        => '1',
        ]);

        $response->assertRedirect(route('musician.songs.index'));
        $profileId = $musician->musicianProfile->musician_profile_id;
        $this->assertDatabaseHas('songs', [
            'musician_profile_id' => $profileId,
            'song_status'         => 'pending_review',
        ]);
        $this->assertDatabaseHas('license_transactions', [
            'musician_profile_id' => $profileId,
            'license_status'      => 'submitted',
        ]);
    }

    public function test_admin_can_curate_and_approve_song()
    {
        $admin = User::where('role', 'admin')->first();
        $song = Song::where('song_status', 'pending_review')->first();

        if ($song) {
            $response = $this->actingAs($admin)->post(route('admin.songs.approve', $song->song_id), [
                'notes' => 'Karya memenuhi standar kurasi platform Svara.'
            ]);

            $response->assertRedirect(route('admin.songs.show', $song->song_id));
            $this->assertEquals('published', $song->fresh()->song_status);
            $tx = $song->fresh()->latestTransaction;
            $this->assertNotNull($tx);
            $this->assertEquals('approved', $tx->license_status);
            $this->assertNotNull($tx->certificate_number);
            $this->assertNotNull($tx->issued_at);
        }
    }

    public function test_authenticated_user_can_rate_and_comment_on_published_song()
    {
        $user = User::whereIn('role', ['musisi', 'musician'])->first();
        $song = Song::where('song_status', 'published')->first();

        $rateRes = $this->actingAs($user)->postJson(route('songs.rate', $song->song_id), [
            'score' => 5
        ]);
        $rateRes->assertStatus(200);
        $this->assertDatabaseHas('ratings', [
            'pengguna_id' => $user->pengguna_id,
            'song_id'     => $song->song_id,
            'score'       => 5,
        ]);

        $commentRes = $this->actingAs($user)->post(route('songs.comment', $song->song_id), [
            'body' => 'Lagu yang luar biasa menginspirasi!'
        ]);
        $commentRes->assertSessionHasNoErrors();
        $this->assertDatabaseHas('comments', [
            'pengguna_id' => $user->pengguna_id,
            'song_id'     => $song->song_id,
            'content'     => 'Lagu yang luar biasa menginspirasi!',
        ]);
    }
}
