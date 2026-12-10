@extends('layouts.app')

@section('title', $user->name . ' ? Musisi | SVARA')

@section('content')
<div class="space-y-8 max-w-6xl mx-auto">

    <!-- Profile Header Card -->
    <div class="bg-gradient-to-r from-purple-950/60 via-dark-card to-dark-base border border-svara-purple/30 rounded-3xl p-6 sm:p-10 flex flex-col sm:flex-row items-center gap-6 sm:gap-8 shadow-2xl relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-svara-purple/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-40 -bottom-20 w-60 h-60 bg-svara-cyan/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative w-28 h-28 sm:w-36 sm:h-36 rounded-3xl overflow-hidden border-2 border-svara-purple/60 shadow-2xl flex-shrink-0">
            <img src="{{ $user->avatar_url }}" 
                 alt="{{ $user->name }}" class="w-full h-full object-cover">
        </div>

        <div class="text-center sm:text-left space-y-2 flex-1 relative z-10">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-svara-purple/20 text-svara-cyan border border-svara-purple/30">
                <i data-lucide="badge-check" class="w-3.5 h-3.5 text-svara-cyan"></i>
                <span>Musisi Terverifikasi SVARA</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">{{ $user->name }}</h1>
            <p class="text-xs text-svara-muted flex items-center justify-center sm:justify-start gap-3">
                <span class="flex items-center gap-1">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-svara-purple"></i>
                    <span>{{ $user->location ?? 'Indonesia' }}</span>
                </span>
                <span>&bull;</span>
                <span class="flex items-center gap-1 text-svara-cyan font-semibold">
                    <i data-lucide="music-2" class="w-3.5 h-3.5"></i>
                    <span>{{ $songs->total() }} Karya Publik</span>
                </span>
            </p>
            <p class="text-xs text-svara-muted/90 max-w-xl pt-1 leading-relaxed">
                {{ $user->bio ?? 'Musisi independen yang berkarya dan mendistribusikan musik di platform digital SVARA.' }}
            </p>
        </div>
    </div>

    <!-- Musician's Published Discography -->
    <div>
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-white tracking-wide">Diskografi Karya</h2>
                <p class="text-xs text-svara-muted">Karya original resmi yang telah terverifikasi dan dipublikasikan</p>
            </div>
            <span class="text-xs font-bold text-svara-cyan bg-dark-card border border-dark-border px-3 py-1.5 rounded-xl">
                {{ $songs->total() }} Lagu
            </span>
        </div>

        @if($songs->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-6">
                @foreach($songs as $song)
                <div class="group bg-dark-card hover:bg-dark-hover border border-dark-border rounded-2xl p-3.5 flex flex-col justify-between transition-all duration-300 hover:shadow-xl hover:shadow-purple-900/20 hover:-translate-y-1">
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
                        <span class="text-[10px] text-svara-cyan font-bold uppercase tracking-wider">{{ $song->genre }}</span>
                        <a href="{{ route('songs.show', $song->slug) }}" class="font-bold text-white text-sm hover:text-svara-purple transition truncate block mt-0.5">
                            {{ $song->title }}
                        </a>
                    </div>
                    <div class="flex items-center justify-between mt-3 pt-2.5 border-t border-dark-border/40 text-[11px] text-svara-muted">
                        <span class="text-amber-400 font-semibold flex items-center gap-1">
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400"></i>
                            {{ number_format($song->average_rating ?? 5.0, 1) }}
                        </span>
                        <span class="flex items-center gap-1">
                            <i data-lucide="headphones" class="w-3.5 h-3.5 text-svara-cyan"></i>
                            {{ number_format($song->plays_count) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="pt-6">
                {{ $songs->links() }}
            </div>
        @else
            <div class="bg-dark-card border border-dark-border rounded-3xl p-12 text-center max-w-md mx-auto">
                <div class="w-16 h-16 rounded-full bg-dark-base border border-dark-border flex items-center justify-center mx-auto mb-4 text-svara-muted">
                    <i data-lucide="music" class="w-8 h-8"></i>
                </div>
                <h3 class="text-base font-bold text-white mb-1">Belum Ada Karya Terpublikasi</h3>
                <p class="text-xs text-svara-muted">Musisi ini belum memiliki karya yang telah selesai diverifikasi oleh kurator.</p>
            </div>
        @endif
    </div>

</div>
@endsection
