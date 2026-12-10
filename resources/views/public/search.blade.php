@extends('layouts.app')

@section('title', 'Pencarian: ' . $q . ' ? SVARA')

@section('content')
<div class="space-y-8 max-w-6xl mx-auto">
    <!-- Search Header -->
    <div class="rounded-2xl overflow-hidden border border-dark-border">
        <div class="h-1 bg-gradient-to-r from-svara-purple via-indigo-500 to-svara-cyan"></div>
        <div class="bg-dark-card px-6 py-5">
            <span class="text-xs uppercase font-bold text-svara-cyan tracking-wider">Hasil Pencarian</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Kata Kunci: <span class="text-transparent bg-clip-text bg-gradient-to-r from-svara-purple to-svara-cyan">"{{ $q }}"</span></h1>
            <p class="text-xs text-svara-muted mt-1.5 flex items-center gap-3">
                <span>Ditemukan <strong class="text-white">{{ $songs->count() }}</strong> lagu</span>
                <span>&bull;</span>
                <span><strong class="text-white">{{ $musicians->count() }}</strong> musisi</span>
            </p>
        </div>
    </div>

    <!-- Musicians Match -->
    @if($musicians->count() > 0)
    <section>
        <h2 class="text-base font-bold text-white mb-4 flex items-center gap-2">
            <i data-lucide="users" class="w-4 h-4 text-svara-purple"></i>
            <span>Musisi Terkait</span>
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
            @foreach($musicians as $m)
            <a href="{{ route('musicians.show', $m->id) }}" class="group bg-dark-card hover:bg-dark-hover border border-dark-border rounded-2xl p-4 text-center transition-all hover:-translate-y-1 block hover:border-svara-purple/40">
                <div class="relative w-16 h-16 mx-auto rounded-full overflow-hidden mb-2.5 border-2 border-svara-purple/30 group-hover:border-svara-cyan transition-colors">
                    <img src="{{ $m->avatar_url }}" 
                         alt="{{ $m->name }}" class="w-full h-full object-cover">
                </div>
                <div class="font-bold text-white text-xs truncate group-hover:text-svara-cyan transition">{{ $m->name }}</div>
                <div class="text-[10px] text-svara-muted truncate mt-0.5">{{ $m->location ?? 'Indonesia' }}</div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Songs Match -->
    <section>
        <h2 class="text-base font-bold text-white mb-4 flex items-center gap-2">
            <i data-lucide="music-2" class="w-4 h-4 text-svara-cyan"></i>
            <span>Karya Musik Ditemukan</span>
        </h2>

        @if($songs->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($songs as $song)
                <div class="group bg-dark-card hover:bg-dark-hover border border-dark-border rounded-2xl p-3.5 flex items-center justify-between gap-4 transition-all hover:border-svara-purple/40">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <div class="relative w-14 h-14 rounded-xl overflow-hidden flex-shrink-0 bg-dark-base">
                            <img src="{{ $song->cover_url }}" alt="{{ $song->title }}" class="w-full h-full object-cover">
                            <button data-audio-url="{{ $song->audio_url }}" 
                                    data-song-id="{{ $song->id }}" 
                                    data-song-title="{{ $song->title }}" 
                                    data-song-artist="{{ $song->artist_name }}" 
                                    data-song-cover="{{ $song->cover_url }}"
                                    class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity text-white">
                                <i data-lucide="play" class="w-5 h-5 fill-white"></i>
                            </button>
                        </div>
                        <div class="overflow-hidden">
                            <a href="{{ route('songs.show', $song->slug) }}" class="font-bold text-white text-sm hover:text-svara-purple transition truncate block">
                                {{ $song->title }}
                            </a>
                            <div class="text-xs text-svara-muted truncate mt-0.5">
                                {{ $song->artist_name }} &bull; <span class="text-svara-cyan font-medium">{{ $song->genre }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <span class="text-xs font-semibold text-amber-400 flex items-center gap-1">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400"></i>
                            {{ number_format($song->average_rating ?? 5.0, 1) }}
                        </span>
                        <button data-audio-url="{{ $song->audio_url }}" 
                                data-song-id="{{ $song->id }}" 
                                data-song-title="{{ $song->title }}" 
                                data-song-artist="{{ $song->artist_name }}" 
                                data-song-cover="{{ $song->cover_url }}"
                                class="w-9 h-9 rounded-xl bg-gradient-to-tr from-svara-purple to-svara-cyan text-white flex items-center justify-center hover:scale-105 transition shadow-md">
                            <i data-lucide="play" class="w-4 h-4 fill-white ml-0.5"></i>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="bg-dark-card border border-dark-border rounded-3xl p-12 text-center max-w-md mx-auto">
                <div class="w-16 h-16 rounded-full bg-dark-base border border-dark-border flex items-center justify-center mx-auto mb-4 text-svara-muted">
                    <i data-lucide="search-x" class="w-8 h-8"></i>
                </div>
                <h3 class="text-base font-bold text-white mb-1">Tidak Ditemukan Hasil</h3>
                <p class="text-xs text-svara-muted mb-4">Tidak ada lagu atau musisi yang cocok dengan kata kunci "{{ $q }}".</p>
                <a href="{{ route('explore') }}" class="inline-flex items-center gap-2 bg-svara-purple hover:bg-svara-purpleDark text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                    <span>Jelajahi Semua Lagu</span>
                </a>
            </div>
        @endif
    </section>
</div>
@endsection
