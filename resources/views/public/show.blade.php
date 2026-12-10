@extends('layouts.app')

@section('title', $song->title . ' — ' . $song->artist_name . ' | SVARA')

@section('content')
<div class="space-y-10 max-w-5xl mx-auto">

    <!-- ── Song Header Card ───────────────────────────────────────────── -->
    <div class="bg-gradient-to-br from-dark-card via-dark-card to-dark-base border border-dark-border rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row items-center md:items-start gap-8 shadow-2xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-72 h-72 bg-svara-purple/10 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Cover Image -->
        <div class="w-48 h-48 sm:w-56 sm:h-56 rounded-2xl overflow-hidden flex-shrink-0 bg-dark-base shadow-2xl border border-dark-border group relative">
            <img src="{{ $song->cover_url }}" alt="{{ $song->title }}" class="w-full h-full object-cover">
            <button data-audio-url="{{ $song->audio_url }}" 
                    data-song-id="{{ $song->id }}" 
                    data-song-title="{{ $song->title }}" 
                    data-song-artist="{{ $song->artist_name }}" 
                    data-song-cover="{{ $song->cover_url }}"
                    class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white cursor-pointer">
                <div class="w-14 h-14 rounded-full bg-svara-purple flex items-center justify-center shadow-xl shadow-purple-600/50 hover:scale-110 transition-transform">
                    <i data-lucide="play" class="w-7 h-7 fill-white ml-1"></i>
                </div>
            </button>
        </div>

        <!-- Song Metadata -->
        <div class="flex-1 text-center md:text-left space-y-4">
            <div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-svara-cyan/15 text-svara-cyan border border-svara-cyan/30">
                    {{ $song->genre }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 flex items-center gap-1">
                    <i data-lucide="check" class="w-3 h-3"></i> Terverifikasi Publikasi SVARA
                </span>
            </div>

            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">{{ $song->title }}</h1>
                <p class="text-sm text-svara-muted mt-1">
                    Karya oleh 
                    <a href="{{ route('musicians.show', $song->musician_id) }}" class="font-bold text-white hover:text-svara-purple underline">
                        {{ $song->artist_name }}
                    </a>
                    &bull; Dirilis pada {{ $song->created_at->translatedFormat('d F Y') }}
                </p>
            </div>

            <!-- Stats & Quick Actions -->
            <div class="flex flex-wrap items-center justify-center md:justify-start gap-6 pt-2">
                <button data-audio-url="{{ $song->audio_url }}" 
                        data-song-id="{{ $song->id }}" 
                        data-song-title="{{ $song->title }}" 
                        data-song-artist="{{ $song->artist_name }}" 
                        data-song-cover="{{ $song->cover_url }}"
                        class="inline-flex items-center gap-2 bg-gradient-to-r from-svara-purple to-svara-cyan hover:opacity-95 text-white font-bold px-6 py-3 rounded-2xl shadow-lg shadow-purple-600/30 transition transform hover:-translate-y-0.5 cursor-pointer">
                    <i data-lucide="play" class="w-5 h-5 fill-white"></i>
                    <span>Putar Sekarang</span>
                </button>

                <div class="flex items-center gap-4 text-xs text-svara-muted border-l border-dark-border pl-4">
                    <span class="flex items-center gap-1.5 font-bold text-amber-400 text-sm">
                        <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                        <span id="display-average-rating">{{ number_format($song->average_rating ?? 5.0, 1) }}</span>
                    </span>
                    <span>&bull;</span>
                    <span class="flex items-center gap-1.5">
                        <i data-lucide="headphones" class="w-4 h-4 text-svara-cyan"></i>
                        {{ number_format($song->plays_count) }} Putar
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- ── Two Column: Details & Rating/Comments ───────────────────────── -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        <!-- Left Column: Song Information & Musician Card -->
        <div class="md:col-span-1 space-y-6">
            <!-- About Song -->
            <div class="bg-dark-card border border-dark-border rounded-2xl p-5 space-y-4">
                <h3 class="font-bold text-white text-sm uppercase tracking-wider text-svara-cyan">Tentang Karya</h3>
                <p class="text-xs text-svara-muted leading-relaxed">
                    {{ $song->description ?? 'Tidak ada deskripsi tambahan untuk lagu ini.' }}
                </p>
                <div class="pt-3 border-t border-dark-border/60 text-xs space-y-2">
                    <div class="flex justify-between">
                        <span class="text-svara-muted">Lisensi</span>
                        <span class="font-medium text-white">{{ $song->license_type ?? 'Lisensi Platform' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-svara-muted">Status Hak Cipta</span>
                        <span class="font-medium text-emerald-400">Original Terverifikasi</span>
                    </div>
                </div>
            </div>

            <!-- Musician Profile Card -->
            <div class="bg-dark-card border border-dark-border rounded-2xl p-5 text-center">
                <div class="w-16 h-16 rounded-full overflow-hidden mx-auto mb-3 border-2 border-svara-purple/40">
                    <img src="{{ $song->musician->avatar_url }}" 
                         alt="{{ $song->artist_name }}" class="w-full h-full object-cover">
                </div>
                <h4 class="font-bold text-white text-sm">{{ $song->artist_name }}</h4>
                <p class="text-xs text-svara-muted mt-1">{{ $song->musisi->location ?? 'Indonesia' }}</p>
                <p class="text-[11px] text-svara-muted/80 mt-2 line-clamp-3">
                    {{ $song->musisi->bio ?? 'Musisi berkarya di platform digital SVARA.' }}
                </p>
                <a href="{{ route('musicians.show', $song->musician_id) }}" class="inline-block mt-4 text-xs font-semibold text-svara-cyan hover:underline">
                    Lihat Profil Lengkap &rarr;
                </a>
            </div>
        </div>

        <!-- Right Column: Interactive Rating & Comments -->
        <div class="md:col-span-2 space-y-6">

            <!-- ── INTERACTIVE RATING WIDGET (Requirement 8) ──────────────── -->
            <div class="bg-dark-card border border-dark-border rounded-2xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-white text-base">Beri Rating Karya Ini</h3>
                        <p class="text-xs text-svara-muted">
                            @if(auth('pendengar')->check())
                                Penilaian tersimpan atas nama <strong class="text-white">{{ auth('pendengar')->user()->displayName }}</strong>
                            @else
                                Silakan login sebagai <strong class="text-svara-cyan">Pendengar</strong> untuk memberikan rating lagu.
                            @endif
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-extrabold text-amber-400 flex items-center gap-1 justify-end">
                            <i data-lucide="star" class="w-5 h-5 fill-amber-400"></i>
                            <span id="current-score-num">{{ number_format($song->average_rating ?? 5.0, 1) }}</span>
                        </div>
                        <div class="text-[11px] text-svara-muted"><span id="total-ratings-count">{{ $song->ratings->count() }}</span> total penilaian</div>
                    </div>
                </div>

                <!-- Star Rating Controller -->
                <div class="pt-3 border-t border-dark-border">
                    @if(auth('pendengar')->check())
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="text-xs text-svara-muted">Pilih Bintang:</span>
                            <div class="flex items-center gap-1.5" id="star-rating-container">
                                @php $myScore = $userRating->score ?? 0; @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    <button type="button" 
                                            onclick="submitRating({{ $i }})" 
                                            class="star-btn p-1 text-2xl transition hover:scale-125 cursor-pointer {{ $i <= $myScore ? 'text-amber-400' : 'text-dark-border hover:text-amber-300' }}"
                                            data-val="{{ $i }}"
                                            title="Beri {{ $i }} Bintang">
                                        ★
                                    </button>
                                @endfor
                            </div>

                            <!-- Feedback Message -->
                            <span id="rating-feedback" class="text-xs text-emerald-400 font-medium ml-2 hidden animate-fade-in flex items-center gap-1">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                <span id="rating-feedback-text">Rating tersimpan!</span>
                            </span>
                        </div>
                    @else
                        <div class="flex flex-wrap items-center justify-between gap-3 bg-dark-base/50 border border-dark-border/60 rounded-xl p-3 text-xs">
                            <span class="text-svara-muted">Ingin memberi rating bintang untuk karya ini?</span>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-lg bg-svara-cyan text-dark-base font-bold hover:opacity-90 transition">Masuk</a>
                                <a href="{{ route('pengunjung.register') }}" class="px-3 py-1.5 rounded-lg border border-dark-border text-white hover:bg-dark-hover transition">Daftar Pendengar</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- ── COMMENTS SECTION (Requirement 7) ───────────────────────── -->
            <div class="bg-dark-card border border-dark-border rounded-2xl p-6 space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-white text-base flex items-center gap-2">
                        <i data-lucide="message-square" class="w-4 h-4 text-svara-purple"></i>
                        <span>Diskusi & Komentar ({{ $song->comments->count() }})</span>
                    </h3>
                </div>

                <!-- Comment Form (Pendengar only) -->
                @if(auth('pendengar')->check())
                    <form action="{{ route('songs.comment', $song->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <div class="flex items-center gap-2.5 text-xs text-svara-muted mb-1">
                            <img src="{{ auth('pendengar')->user()->avatar_url }}" class="w-6 h-6 rounded-full object-cover">
                            <span>Berkomentar sebagai <strong class="text-white">{{ auth('pendengar')->user()->displayName }}</strong> 
                            <span class="text-svara-cyan font-mono text-[11px]">(@<span>{{ auth('pendengar')->user()->username ?? 'pendengar' }}</span>)</span>:</span>
                        </div>
                        <textarea name="body" rows="3" required placeholder="Tuliskan apresiasi, ulasan, atau pesan untuk musisi..." 
                                  class="w-full bg-dark-base border border-dark-border rounded-xl p-3 text-xs text-white placeholder:text-svara-muted/60 focus:outline-none focus:border-svara-purple"></textarea>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-gradient-to-r from-svara-purple to-svara-cyan hover:opacity-95 text-white text-xs font-semibold px-5 py-2.5 rounded-xl transition shadow-md shadow-purple-600/20">
                                Kirim Komentar
                            </button>
                        </div>
                    </form>
                @else
                    <div class="bg-dark-base/50 border border-dark-border rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 text-xs">
                            <div class="w-7 h-7 rounded-full bg-dark-card border border-dark-border flex items-center justify-center text-svara-muted">
                                <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                            </div>
                            <div>
                                <div class="font-bold text-white">Komentar Khusus Pendengar Terdaftar</div>
                                <div class="text-[11px] text-svara-muted">Tamu hanya dapat mendengarkan katalog lagu. Masuk sebagai Pendengar untuk berdiskusi.</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 text-xs shrink-0">
                            <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl bg-svara-cyan text-dark-base font-bold hover:opacity-90 transition">Masuk</a>
                            <a href="{{ route('pengunjung.register') }}" class="px-3.5 py-2 rounded-xl border border-dark-border text-white hover:bg-dark-hover transition">Daftar</a>
                        </div>
                    </div>
                @endif

                <!-- Comment List -->
                <div class="space-y-4 pt-2">
                    @forelse($song->comments->sortByDesc('created_at') as $comment)
                        <div class="bg-dark-base/40 border border-dark-border/60 rounded-xl p-4 flex gap-3 transition hover:border-dark-border">
                            <!-- Avatar (Pengunjung / Musisi / Tamu) -->
                            <img src="{{ $comment->author_avatar_url }}" 
                                 alt="{{ $comment->author_name }}"
                                 class="w-10 h-10 rounded-full object-cover flex-shrink-0 border border-dark-border">

                            <div class="flex-1 overflow-hidden">
                                <div class="flex flex-wrap items-center justify-between gap-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-xs text-white">{{ $comment->author_name }}</span>
                                        @if($comment->author_username)
                                            <span class="text-[11px] text-svara-muted font-mono">@<span>{{ $comment->author_username }}</span></span>
                                        @endif

                                        <!-- Role Badge (Requirement 7) -->
                                        @if($comment->user)
                                            @if($comment->user->isMusician())
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-svara-purple/20 text-svara-purple border border-svara-purple/30">Musisi</span>
                                            @elseif($comment->user->isAdmin())
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-500/20 text-amber-400 border border-amber-500/30">Kurator</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-svara-cyan/15 text-svara-cyan border border-svara-cyan/30">Pengunjung</span>
                                            @endif
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-dark-base text-svara-muted border border-dark-border">Tamu</span>
                                        @endif
                                    </div>
                                    <span class="text-[10px] text-svara-muted">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>

                                <p class="text-xs text-svara-text/90 mt-1.5 leading-relaxed break-words">
                                    {{ e($comment->content) }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-xs text-svara-muted">
                            Belum ada komentar untuk karya ini. Jadilah yang pertama memberikan apresiasi!
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <!-- ── Related Songs from Same Genre ──────────────────────────────── -->
    @if($relatedSongs->count() > 0)
    <div class="pt-6 border-t border-dark-border">
        <h3 class="font-bold text-white text-base mb-4">Lagu Sejenis (Genre: {{ $song->genre }})</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach($relatedSongs as $rel)
            <div class="group bg-dark-card hover:bg-dark-hover border border-dark-border rounded-2xl p-3 flex flex-col justify-between transition-all hover:border-svara-purple/40 hover:-translate-y-1">
                <div class="relative aspect-square rounded-xl overflow-hidden mb-2.5 bg-dark-base">
                    <img src="{{ $rel->cover_url }}" alt="{{ $rel->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <button data-audio-url="{{ $rel->audio_url }}" 
                                data-song-id="{{ $rel->id }}" 
                                data-song-title="{{ $rel->title }}" 
                                data-song-artist="{{ $rel->artist_name }}" 
                                data-song-cover="{{ $rel->cover_url }}"
                                class="w-10 h-10 rounded-full bg-svara-purple text-white flex items-center justify-center shadow-lg shadow-purple-600/40 hover:scale-110 transition-transform cursor-pointer">
                            <i data-lucide="play" class="w-5 h-5 fill-white ml-0.5"></i>
                        </button>
                    </div>
                </div>
                <a href="{{ route('songs.show', $rel->slug) }}" class="font-bold text-white text-xs hover:text-svara-cyan transition truncate block">
                    {{ $rel->title }}
                </a>
                <div class="text-[11px] text-svara-muted truncate mt-0.5">{{ $rel->artist_name }}</div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>

@push('scripts')
<script>
    function submitRating(score) {
        fetch("{{ route('songs.rate', $song->id) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                score: score
            })
        })
        .then(res => {
            if (!res.ok) throw new Error('Gagal menyimpan rating');
            return res.json();
        })
        .then(data => {
            if (data.average_rating) {
                document.getElementById('current-score-num').textContent = Number(data.average_rating).toFixed(1);
                document.getElementById('display-average-rating').textContent = Number(data.average_rating).toFixed(1);
                if (data.total_ratings) {
                    document.getElementById('total-ratings-count').textContent = data.total_ratings;
                }
                
                // Update star colors
                const buttons = document.querySelectorAll('.star-btn');
                buttons.forEach(btn => {
                    const val = parseInt(btn.dataset.val);
                    if (val <= score) {
                        btn.classList.add('text-amber-400');
                        btn.classList.remove('text-dark-border');
                    } else {
                        btn.classList.remove('text-amber-400');
                        btn.classList.add('text-dark-border');
                    }
                });

                const feedback = document.getElementById('rating-feedback');
                const feedbackText = document.getElementById('rating-feedback-text');
                feedbackText.textContent = data.reviewer_name ? `Rating tersimpan sebagai ${data.reviewer_name}!` : 'Rating tersimpan!';
                feedback.classList.remove('hidden');
                setTimeout(() => feedback.classList.add('hidden'), 4000);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Tidak dapat menyimpan rating. Silakan coba lagi.');
        });
    }
</script>
@endpush
@endsection
