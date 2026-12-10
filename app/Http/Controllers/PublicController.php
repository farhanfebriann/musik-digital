<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Musisi;
use App\Models\Rating;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class PublicController extends Controller
{
    public function index()
    {
        $latestSongs  = Song::published()->with('musisi')->latest()->take(8)->get();
        $popularSongs = Song::published()->with('musisi')->orderByDesc('average_rating')->take(8)->get();
        $genres       = Song::published()->distinct()->pluck('genre')->filter()->values();
        $musicians    = Musisi::whereHas('songs', fn($q) => $q->published())
                            ->take(6)->get();
        return view('public.index', compact('latestSongs', 'popularSongs', 'genres', 'musicians'));
    }

    public function explore(Request $request)
    {
        $query  = Song::published()->with('musisi');
        $genre  = $request->get('genre');
        $sort   = $request->get('sort', 'latest');
        $search = $request->get('q');

        if ($genre) {
            $query->where('genre', $genre);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('artist_name', 'like', "%{$search}%")
                  ->orWhere('genre', 'like', "%{$search}%");
            });
        }
        match ($sort) {
            'popular' => $query->orderByDesc('plays_count'),
            'rating'  => $query->orderByDesc('average_rating'),
            default   => $query->latest(),
        };

        $songs  = $query->paginate(12)->withQueryString();
        $genres = Song::published()->distinct()->pluck('genre')->filter()->values();
        return view('public.explore', compact('songs', 'genres', 'genre', 'sort', 'search'));
    }

    public function show(Request $request, string $slug)
    {
        $song = Song::published()
                    ->with(['musisi', 'certificate', 'comments.pendengar', 'ratings'])
                    ->where('slug', $slug)
                    ->firstOrFail();

        $song->increment('plays_count');

        $userRating = null;
        if (Auth::guard('pendengar')->check()) {
            $userRating = Rating::where('pendengar_id', Auth::guard('pendengar')->id())
                                ->where('song_id', $song->song_id)
                                ->first();
        }

        $relatedSongs = Song::published()
                            ->where('genre', $song->genre)
                            ->where('song_id', '!=', $song->song_id)
                            ->take(4)->get();

        return view('public.show', compact('song', 'userRating', 'relatedSongs'));
    }

    public function musician(int $id)
    {
        $user  = Musisi::findOrFail($id);
        $songs = $user->songs()->published()->latest()->paginate(12);
        return view('public.musician', compact('user', 'songs'));
    }

    public function search(Request $request)
    {
        $q         = trim($request->get('q', ''));
        $songs     = collect();
        $musicians = collect();

        if (strlen($q) >= 2) {
            $songs = Song::published()
                         ->with('musisi')
                         ->where(function ($query) use ($q) {
                             $query->where('title', 'like', "%{$q}%")
                                   ->orWhere('artist_name', 'like', "%{$q}%")
                                   ->orWhere('genre', 'like', "%{$q}%");
                         })->take(10)->get();

            $musicians = Musisi::where(function ($query) use ($q) {
                                 $query->where('name', 'like', "%{$q}%")
                                       ->orWhere('stage_name', 'like', "%{$q}%")
                                       ->orWhere('username', 'like', "%{$q}%");
                             })
                             ->take(6)->get();
        }

        return view('public.search', compact('songs', 'musicians', 'q'));
    }

    public function streamAudio(int $id)
    {
        $song = Song::findOrFail($id);

        if (!$song->isPublished()) {
            $isAdmin = Auth::guard('admin')->check();
            $isOwnerMusisi = Auth::guard('musisi')->check() && (int) Auth::guard('musisi')->id() === (int) $song->musisi_id;

            if (!$isAdmin && !$isOwnerMusisi) {
                abort(403);
            }
        }

        if (!$song->audio_path) {
            abort(404, 'File audio tidak tersedia.');
        }

        $path = storage_path('app/public/' . $song->audio_path);
        if (!file_exists($path)) {
            abort(404, 'File audio tidak ditemukan.');
        }

        return response()->file($path, [
            'Content-Type'  => 'audio/mpeg',
            'Accept-Ranges' => 'bytes',
        ]);
    }

    public function rateSong(Request $request, int $id)
    {
        if (!Auth::guard('pendengar')->check()) {
            return response()->json(['error' => 'Silakan login sebagai Pendengar untuk memberi rating.'], 401);
        }

        $rateLimitKey = 'rate-song:' . Auth::guard('pendengar')->id();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 30)) {
            return response()->json(['error' => 'Terlalu banyak permintaan rating. Coba sesaat lagi.'], 429);
        }
        RateLimiter::hit($rateLimitKey, 60);

        $song = Song::published()->findOrFail($id);
        $validated = $request->validate([
            'score' => 'required|integer|min:1|max:5',
        ]);

        /** @var \App\Models\Pendengar $pendengar */
        $pendengar = Auth::guard('pendengar')->user();

        Rating::updateOrCreate(
            ['pendengar_id' => $pendengar->pendengar_id, 'song_id' => $song->song_id],
            ['score' => $validated['score']]
        );

        $avg = Rating::where('song_id', $song->song_id)->avg('score');
        $totalRatings = Rating::where('song_id', $song->song_id)->count();
        $song->update(['average_rating' => round($avg, 2)]);

        return response()->json([
            'message'         => 'Rating berhasil disimpan.',
            'average_rating'  => round($avg, 2),
            'total_ratings'   => $totalRatings,
            'user_score'      => (int) $validated['score'],
            'reviewer_name'   => $pendengar->displayName,
            'reviewer_avatar' => $pendengar->avatar_url,
            'is_guest'        => false,
        ]);
    }

    public function commentSong(Request $request, int $id)
    {
        if (!Auth::guard('pendengar')->check()) {
            return redirect()->route('login')->withErrors(['comment' => 'Silakan login sebagai Pendengar untuk berkomentar.']);
        }

        $rateLimitKey = 'comment-song:' . Auth::guard('pendengar')->id();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 20)) {
            return back()->withErrors(['comment' => 'Terlalu banyak komentar dalam waktu singkat. Harap tunggu beberapa saat.']);
        }
        RateLimiter::hit($rateLimitKey, 60);

        $song = Song::published()->findOrFail($id);

        $validated = $request->validate([
            'body' => 'required|string|min:2|max:500',
        ], [
            'body.required' => 'Komentar tidak boleh kosong.',
            'body.min'      => 'Komentar minimal 2 karakter.',
            'body.max'      => 'Komentar maksimal 500 karakter.',
        ]);

        Comment::create([
            'pendengar_id' => Auth::guard('pendengar')->id(),
            'song_id'      => $song->song_id,
            'content'      => strip_tags($validated['body']),
            'is_approved'  => true,
        ]);

        return back()->with('success', 'Komentar Anda berhasil dipublikasikan!');
    }
}
