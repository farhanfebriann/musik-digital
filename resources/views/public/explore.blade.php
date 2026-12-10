@extends('layouts.app')

@section('title', 'Jelajahi Musik — SVARA')

@section('content')
<div class="space-y-8 max-w-7xl mx-auto">
    <!-- Header: gradient top band + title -->
    <div class="rounded-2xl overflow-hidden border border-dark-border">
        <div class="h-1 bg-gradient-to-r from-svara-purple via-indigo-500 to-svara-cyan"></div>
        <div class="bg-dark-card px-6 py-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Jelajahi Musik</h1>
                <p class="text-xs text-svara-muted mt-1">Temukan berbagai karya musik original pilihan dari musisi seluruh tanah air</p>
            </div>

            <!-- Filter & Sorting Form -->
            <form action="{{ route('explore') }}" method="GET" class="flex flex-wrap items-center gap-3">
                @if(request('q'))
                    <input type="hidden" name="q" value="{{ request('q') }}">
                @endif

                <!-- Genre Dropdown -->
                <select name="genre" onchange="this.form.submit()" class="bg-dark-base text-white text-xs px-3 py-3 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple cursor-pointer">
                    <option value="">Semua Genre</option>
                    @foreach($genres as $g)
                        <option value="{{ $g }}" {{ $genre == $g ? 'selected' : '' }}>{{ $g }}</option>
                    @endforeach
                </select>

                <!-- Sort Dropdown -->
                <select name="sort" onchange="this.form.submit()" class="bg-dark-base text-white text-xs px-3 py-3 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple cursor-pointer">
                    <option value="latest" {{ $sort == 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="popular" {{ $sort == 'popular' ? 'selected' : '' }}>Paling Banyak Diputar</option>
                    <option value="rating" {{ $sort == 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Active Filter Tags + Result Count Row -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="text-xs text-svara-muted">Menampilkan {{ $songs->total() }} karya</div>
        @if($genre || $search)
        <div class="flex items-center gap-2 flex-wrap">
            <span class="text-xs text-svara-muted">Filter Aktif:</span>
            @if($genre)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-svara-purple/20 text-svara-purple border border-svara-purple/30 text-xs">
                    <span>Genre: {{ $genre }}</span>
                    <a href="{{ route('explore', array_merge(request()->except('genre'))) }}" class="hover:text-white">&times;</a>
                </span>
            @endif
            @if($search)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-svara-cyan/20 text-svara-cyan border border-svara-cyan/30 text-xs">
                    <span>Pencarian: "{{ $search }}"</span>
                    <a href="{{ route('explore', array_merge(request()->except('q'))) }}" class="hover:text-white">&times;</a>
                </span>
            @endif
            <a href="{{ route('explore') }}" class="text-xs text-rose-400 hover:underline ml-2">Reset Semua</a>
        </div>
        @endif
    </div>

    <!-- Songs Grid -->
    @if($songs->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-6">
            @foreach($songs as $song)
            <div class="group bg-dark-card hover:bg-dark-hover border border-dark-border rounded-2xl p-3.5 transition-all duration-300 hover:shadow-xl hover:shadow-purple-900/20 hover:-translate-y-1 flex flex-col justify-between">
                <div class="relative aspect-square rounded-xl overflow-hidden mb-3 bg-dark-base">
                    <img src="{{ $song->cover_url }}" alt="{{ $song->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <button data-audio-url="{{ $song->audio_url }}" 
                                data-song-id="{{ $song->id }}" 
                                data-song-title="{{ $song->title }}" 
                                data-song-artist="{{ $song->artist_name }}" 
                                data-song-cover="{{ $song->cover_url }}"
                                class="w-11 h-11 rounded-full bg-svara-purple text-white flex items-center justify-center shadow-lg shadow-purple-600/40 hover:scale-110 transition-transform">
                            <i data-lucide="play" class="w-5 h-5 fill-white ml-0.5"></i>
                        </button>
                    </div>
                </div>

                <div>
                    <span class="text-[10px] font-semibold text-svara-cyan uppercase tracking-wider">{{ $song->genre }}</span>
                    <a href="{{ route('songs.show', $song->slug) }}" class="font-bold text-white text-sm hover:text-svara-purple transition truncate block mt-0.5">
                        {{ $song->title }}
                    </a>
                    <a href="{{ route('musicians.show', $song->musician_id) }}" class="text-xs text-svara-muted hover:text-white transition truncate block">
                        {{ $song->artist_name }}
                    </a>
                </div>

                <div class="flex items-center justify-between mt-3 pt-2.5 border-t border-dark-border/40 text-[11px] text-svara-muted">
                    <span class="flex items-center gap-1 text-amber-400 font-medium">
                        <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400"></i>
                        {{ number_format($song->average_rating ?? 5.0, 1) }}
                    </span>
                    <span class="flex items-center gap-1">
                        <i data-lucide="headphones" class="w-3.5 h-3.5"></i>
                        {{ number_format($song->plays_count) }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pt-6">
            {{ $songs->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-dark-card border border-dark-border rounded-3xl p-14 text-center max-w-md mx-auto">
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-svara-purple/20 to-svara-cyan/10 border border-dark-border flex items-center justify-center mx-auto mb-5 text-svara-muted">
                <i data-lucide="music-2" class="w-9 h-9 text-svara-purple"></i>
            </div>
            <h3 class="text-xl font-extrabold text-white mb-2">Tidak Ada Lagu Ditemukan</h3>
            <p class="text-sm text-svara-muted mb-7 leading-relaxed">Coba ubah kata kunci pencarian<br>atau pilih filter genre lain.</p>
            <a href="{{ route('explore') }}" class="inline-flex items-center gap-2 bg-svara-purple hover:bg-svara-purpleDark text-white text-xs font-semibold px-5 py-3 rounded-xl transition">
                <i data-lucide="refresh-ccw" class="w-3.5 h-3.5"></i>
                <span>Reset Pencarian</span>
            </a>
        </div>
    @endif
</div>
@endsection
