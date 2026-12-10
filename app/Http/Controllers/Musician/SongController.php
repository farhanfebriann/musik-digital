<?php

namespace App\Http\Controllers\Musician;

use App\Http\Controllers\Controller;
use App\Models\LicenseTransaction;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SongController extends Controller
{
    private function getMusisiId(): int
    {
        return (int) Auth::guard('musisi')->id();
    }

    public function index()
    {
        $musisiId = $this->getMusisiId();
        $songs = Song::where('musisi_id', $musisiId)
                     ->with('transactions')
                     ->latest()->paginate(10);
        return view('musician.songs.index', compact('songs'));
    }

    public function create()
    {
        $genres = ['Pop', 'Rock', 'Jazz', 'Electronic', 'Folk', 'R&B', 'Indie', 'Acoustic', 'Hip-Hop', 'Classical', 'Dangdut', 'Keroncong', 'Metal'];
        return view('musician.songs.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'                  => 'required|string|max:255',
            'genre'                  => 'required|string|max:100',
            'release_year'           => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'description'            => 'nullable|string|max:2000',
            'artist_name'            => 'required|string|max:255',
            'license_type'           => 'required|string|max:255',
            'copyright_info'         => 'required|string|max:1000',
            'audio_file'             => 'required|file|mimes:mp3,wav,flac,ogg,aac|max:51200',
            'cover_file'             => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'ownership_declaration'  => 'required|accepted',
            'terms_accepted'         => 'required|accepted',
        ]);

        try {
            $musisiId = $this->getMusisiId();

            DB::transaction(function () use ($request, $validated, $musisiId) {
                $audioFile = $request->file('audio_file');
                $audioName = Str::uuid() . '.' . $audioFile->getClientOriginalExtension();
                $audioPath = $audioFile->storeAs('songs/audio', $audioName, 'public');

                $coverFile = $request->file('cover_file');
                $coverName = Str::uuid() . '.' . $coverFile->getClientOriginalExtension();
                $coverPath = $coverFile->storeAs('songs/covers', $coverName, 'public');

                $song = Song::create([
                    'musisi_id'             => $musisiId,
                    'title'                 => $validated['title'],
                    'genre'                 => $validated['genre'],
                    'release_year'          => $validated['release_year'] ?? (int) date('Y'),
                    'description'           => $validated['description'],
                    'artist_name'           => $validated['artist_name'],
                    'audio_path'            => $audioPath,
                    'cover_path'            => $coverPath,
                    'song_status'           => 'pending_review',
                    'license_type'          => $validated['license_type'],
                    'ownership_declaration' => true,
                    'terms_accepted'        => true,
                    'copyright_info'        => $validated['copyright_info'],
                ]);

                LicenseTransaction::create([
                    'musisi_id'      => $musisiId,
                    'song_id'        => $song->song_id,
                    'agreement_type' => 'publication_license',
                    'license_status' => 'submitted',
                    'agreed_at'      => now(),
                ]);
            });
        } catch (\Exception $e) {
            return back()->withErrors(['general' => 'Gagal mengajukan lagu. Silakan coba lagi.'])->withInput();
        }

        return redirect()->route('musician.songs.index')
                         ->with('success', 'Lagu berhasil diajukan untuk dikurasi!');
    }

    public function show(int $id)
    {
        $musisiId = $this->getMusisiId();
        $song = Song::where('musisi_id', $musisiId)
                    ->with(['reviews.admin', 'transactions', 'certificate'])
                    ->findOrFail($id);
        return view('musician.songs.show', compact('song'));
    }

    public function resubmit(Request $request, int $id)
    {
        $musisiId = $this->getMusisiId();
        $song = Song::where('musisi_id', $musisiId)
                    ->whereIn('song_status', ['rejected', 'revision_required'])
                    ->findOrFail($id);

        $validated = $request->validate([
            'audio_file'     => 'nullable|file|mimes:mp3,wav,flac,ogg,aac|max:51200',
            'cover_file'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'description'    => 'nullable|string|max:2000',
            'copyright_info' => 'nullable|string|max:1000',
        ]);

        try {
            DB::transaction(function () use ($request, $validated, $song, $musisiId) {
                $updates = ['song_status' => 'pending_review'];

                if ($request->hasFile('audio_file')) {
                    if ($song->audio_path) Storage::disk('public')->delete($song->audio_path);
                    $audioFile = $request->file('audio_file');
                    $audioName = Str::uuid() . '.' . $audioFile->getClientOriginalExtension();
                    $updates['audio_path'] = $audioFile->storeAs('songs/audio', $audioName, 'public');
                }
                if ($request->hasFile('cover_file')) {
                    if ($song->cover_path) Storage::disk('public')->delete($song->cover_path);
                    $coverFile = $request->file('cover_file');
                    $coverName = Str::uuid() . '.' . $coverFile->getClientOriginalExtension();
                    $updates['cover_path'] = $coverFile->storeAs('songs/covers', $coverName, 'public');
                }
                if (isset($validated['description'])) $updates['description'] = $validated['description'];
                if (isset($validated['copyright_info'])) $updates['copyright_info'] = $validated['copyright_info'];

                $song->update($updates);

                LicenseTransaction::create([
                    'musisi_id'      => $musisiId,
                    'song_id'        => $song->song_id,
                    'agreement_type' => 'publication_license',
                    'license_status' => 'submitted',
                    'agreed_at'      => now(),
                ]);
            });
        } catch (\Exception $e) {
            return back()->withErrors(['general' => 'Gagal mengajukan ulang lagu.']);
        }

        return redirect()->route('musician.songs.show', $song->song_id)
                         ->with('success', 'Lagu berhasil diajukan ulang.');
    }
}
