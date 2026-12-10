@extends('layouts.app')

@section('title', 'SVARA — Platform Musik Digital & Kurasi Karya')

{{-- ── Custom animation styles ─────────────────────────────────────────── --}}
@push('styles')
<style>
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50%       { transform: translateY(-12px); }
    }
    @keyframes float-delayed {
        0%, 100% { transform: translateY(0px) scale(1); }
        50%       { transform: translateY(-18px) scale(1.05); }
    }
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 20px rgba(139,92,246,0.3); }
        50%       { box-shadow: 0 0 45px rgba(139,92,246,0.65); }
    }
    @keyframes waveform {
        0%, 100% { transform: scaleY(1); }
        50%       { transform: scaleY(0.4); }
    }
    @keyframes shimmer {
        0%   { background-position: -200% center; }
        100% { background-position:  200% center; }
    }
    .animate-float          { animation: float 6s ease-in-out infinite; }
    .animate-float-delayed  { animation: float-delayed 8s ease-in-out infinite 1.5s; }
    .animate-pulse-glow     { animation: pulse-glow 3s ease-in-out infinite; }
    .animate-shimmer-text {
        background: linear-gradient(90deg, #8B5CF6 0%, #22D3EE 40%, #8B5CF6 80%);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: shimmer 4s linear infinite;
    }
    /* Waveform bars */
    .waveform-bar { animation: waveform 1.2s ease-in-out infinite; }
    .waveform-bar:nth-child(2)  { animation-delay: 0.1s; }
    .waveform-bar:nth-child(3)  { animation-delay: 0.2s; }
    .waveform-bar:nth-child(4)  { animation-delay: 0.05s; }
    .waveform-bar:nth-child(5)  { animation-delay: 0.15s; }
    .waveform-bar:nth-child(6)  { animation-delay: 0.3s; }
    .waveform-bar:nth-child(7)  { animation-delay: 0.08s; }
    .waveform-bar:nth-child(8)  { animation-delay: 0.25s; }
    .waveform-bar:nth-child(9)  { animation-delay: 0.18s; }
    .waveform-bar:nth-child(10) { animation-delay: 0.35s; }
    .waveform-bar:nth-child(11) { animation-delay: 0.12s; }
    .waveform-bar:nth-child(12) { animation-delay: 0.22s; }
    /* Step card connector line (desktop) */
    .step-connector::after {
        content: '';
        position: absolute;
        top: 50%;
        right: -1.5rem;
        width: 3rem;
        height: 2px;
        background: linear-gradient(90deg, #8B5CF6, #22D3EE);
        opacity: 0.4;
    }
    @media (max-width: 767px) { .step-connector::after { display: none; } }
    /* Song card glow on hover */
    .song-card:hover { box-shadow: 0 8px 40px rgba(139,92,246,0.22), 0 2px 8px rgba(0,0,0,0.4); }
</style>
@endpush

@section('content')
<div class="space-y-14 max-w-7xl mx-auto">

    {{-- ── Hero Banner Section ──────────────────────────────────────────── --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-purple-950/80 via-dark-card to-dark-base border border-svara-purple/35 shadow-2xl animate-pulse-glow" style="min-height:420px;">

        {{-- Background glow blobs --}}
        <div class="absolute -right-24 -top-24 w-[28rem] h-[28rem] bg-svara-purple/25 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-32 -bottom-24 w-72 h-72 bg-svara-cyan/18 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute left-1/2 top-0 w-40 h-40 bg-indigo-500/15 rounded-full blur-2xl pointer-events-none -translate-x-1/2"></div>

        {{-- Floating decorative circles --}}
        <div class="absolute top-8 right-[45%] w-5 h-5 rounded-full bg-svara-purple/40 border border-svara-purple/60 animate-float pointer-events-none hidden sm:block"></div>
        <div class="absolute top-24 right-[38%] w-3 h-3 rounded-full bg-svara-cyan/50 animate-float-delayed pointer-events-none hidden sm:block"></div>
        <div class="absolute bottom-12 right-[42%] w-4 h-4 rounded-full bg-indigo-400/40 animate-float pointer-events-none hidden sm:block" style="animation-delay:2s;"></div>
        <div class="absolute top-16 right-[32%] w-2.5 h-2.5 rounded-full bg-svara-purple/60 animate-float-delayed pointer-events-none hidden md:block" style="animation-delay:3s;"></div>
        <div class="absolute bottom-20 right-[35%] w-3.5 h-3.5 rounded-full bg-svara-cyan/35 animate-float pointer-events-none hidden md:block" style="animation-delay:1s;"></div>

        <div class="relative z-10 flex flex-col lg:flex-row items-center gap-10 p-8 sm:p-12 lg:p-14">

            {{-- Left: Text content --}}
            <div class="flex-1 max-w-2xl">
                {{-- Badge --}}
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-svara-purple/20 border border-svara-purple/40 text-svara-cyan text-xs font-semibold uppercase tracking-wider mb-5">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    <span>Platform Kurasi & Distribusi Musik</span>
                </div>

                {{-- Heading --}}
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-[1.12] mb-5">
                    Karya Musikmu,<br>
                    <span class="animate-shimmer-text">Ruang untuk Berkarya</span>
                </h1>

                {{-- Description --}}
                <p class="text-base text-svara-muted leading-relaxed mb-8 max-w-lg">
                    SVARA menghubungkan musisi independen dengan pendengar sejati. Ajukan karyamu, lewati kurasi profesional, dapatkan bukti lisensi publikasi platform, dan dengarkan musik original tanpa batas.
                </p>

                {{-- CTA Buttons --}}
                <div class="flex flex-wrap items-center gap-4 mb-8">
                    <a href="{{ route('explore') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-svara-purple to-svara-cyan text-white text-sm font-bold px-7 py-3.5 rounded-2xl hover:opacity-90 shadow-xl shadow-purple-600/35 transition-all transform hover:-translate-y-0.5 hover:shadow-purple-600/50">
                        <i data-lucide="play" class="w-4 h-4 fill-white"></i>
                        <span>Jelajahi Musik</span>
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 bg-dark-card/80 hover:bg-dark-hover border border-dark-border hover:border-svara-purple/50 text-white text-sm font-semibold px-7 py-3.5 rounded-2xl transition-all">
                        <i data-lucide="upload-cloud" class="w-4 h-4 text-svara-cyan"></i>
                        <span>Ajukan Karya Musik</span>
                    </a>
                </div>

                {{-- Stats mini-strip below buttons --}}
                <div class="flex flex-wrap items-center gap-6">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-svara-purple/20 flex items-center justify-center">
                            <i data-lucide="music" class="w-4 h-4 text-svara-purple"></i>
                        </div>
                        <div>
                            <div class="text-white font-extrabold text-sm leading-none">{{ $popularSongs->count() + $latestSongs->count() }}+</div>
                            <div class="text-[10px] text-svara-muted mt-0.5">Lagu Terkurasi</div>
                        </div>
                    </div>
                    <div class="w-px h-8 bg-dark-border hidden sm:block"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-svara-cyan/20 flex items-center justify-center">
                            <i data-lucide="users" class="w-4 h-4 text-svara-cyan"></i>
                        </div>
                        <div>
                            <div class="text-white font-extrabold text-sm leading-none">{{ $musicians->count() }}+</div>
                            <div class="text-[10px] text-svara-muted mt-0.5">Musisi Terverifikasi</div>
                        </div>
                    </div>
                    <div class="w-px h-8 bg-dark-border hidden sm:block"></div>
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/20 flex items-center justify-center">
                            <i data-lucide="shield-check" class="w-4 h-4 text-amber-400"></i>
                        </div>
                        <div>
                            <div class="text-white font-extrabold text-sm leading-none">100%</div>
                            <div class="text-[10px] text-svara-muted mt-0.5">Orisinalitas Terjamin</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Animated Waveform Decoration --}}
            <div class="hidden lg:flex flex-col items-center justify-center flex-shrink-0 w-60 gap-5 animate-float" style="animation-delay:0.5s;">
                {{-- Waveform bars --}}
                <div class="relative w-52 h-32 flex items-end justify-center gap-[3px]">
                    @php $heights = [28, 48, 36, 64, 80, 52, 96, 60, 44, 112, 72, 40, 88, 56, 32, 76, 48, 64, 36, 92]; @endphp
                    @foreach($heights as $h)
                    <div class="waveform-bar rounded-full bg-gradient-to-t from-svara-purple to-svara-cyan opacity-80"
                         style="width:6px; height:{{ $h }}px; animation-delay:{{ $loop->index * 0.07 }}s;"></div>
                    @endforeach
                </div>
                {{-- Disc decoration --}}
                <div class="w-28 h-28 rounded-full bg-gradient-to-br from-svara-purple/40 to-svara-cyan/30 border-4 border-svara-purple/40 flex items-center justify-center shadow-2xl shadow-purple-600/30 animate-pulse-glow">
                    <i data-lucide="disc-3" class="w-14 h-14 text-svara-purple/80"></i>
                </div>
                <div class="px-3 py-1.5 rounded-full bg-dark-base/70 border border-svara-purple/30 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-svara-cyan animate-pulse"></span>
                    <span class="text-[11px] text-svara-muted font-semibold">Now Playing&hellip;</span>
                </div>
            </div>

        </div>
    </div>

    {{-- ── Platform Stats Strip ─────────────────────────────────────────── --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-dark-card border border-dark-border rounded-2xl p-5 text-center hover:border-svara-purple/40 transition group">
            <i data-lucide="music-2" class="w-6 h-6 text-svara-purple mx-auto mb-2 group-hover:scale-110 transition-transform"></i>
            <div class="text-2xl font-extrabold text-svara-purple">{{ $popularSongs->count() + $latestSongs->count() }}+</div>
            <div class="text-xs text-svara-muted mt-1">Karya Terverifikasi</div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-2xl p-5 text-center hover:border-svara-cyan/40 transition group">
            <i data-lucide="users-2" class="w-6 h-6 text-svara-cyan mx-auto mb-2 group-hover:scale-110 transition-transform"></i>
            <div class="text-2xl font-extrabold text-svara-cyan">{{ $musicians->count() }}+</div>
            <div class="text-xs text-svara-muted mt-1">Musisi Aktif</div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-2xl p-5 text-center hover:border-amber-400/40 transition group">
            <i data-lucide="star" class="w-6 h-6 text-amber-400 mx-auto mb-2 group-hover:scale-110 transition-transform fill-amber-400"></i>
            <div class="text-2xl font-extrabold text-amber-400">4.8+</div>
            <div class="text-xs text-svara-muted mt-1">Rata-rata Rating</div>
        </div>
        <div class="bg-dark-card border border-dark-border rounded-2xl p-5 text-center hover:border-green-400/40 transition group">
            <i data-lucide="shield-check" class="w-6 h-6 text-green-400 mx-auto mb-2 group-hover:scale-110 transition-transform"></i>
            <div class="text-2xl font-extrabold text-green-400">100%</div>
            <div class="text-xs text-svara-muted mt-1">Karya Original</div>
        </div>
    </div>

    {{-- ── Featured / Trending Section ─────────────────────────────────── --}}
    @if($popularSongs->count() > 0)
    <section>
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-white tracking-wide flex items-center gap-2">
                    <i data-lucide="trending-up" class="w-5 h-5 text-svara-purple"></i>
                    Lagu Populer &amp; Pilihan
                </h2>
                <p class="text-xs text-svara-muted mt-0.5">Karya dengan rating dan apresiasi tertinggi dari pendengar</p>
            </div>
            <a href="{{ route('explore', ['sort' => 'rating']) }}" class="text-xs font-semibold text-svara-cyan hover:underline flex items-center gap-1 shrink-0">
                <span>Lihat Semua</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 sm:gap-6">
            @foreach($popularSongs->take(4) as $song)
            <div class="song-card group bg-dark-card hover:bg-dark-hover border border-dark-border rounded-2xl p-4 transition-all duration-300 hover:-translate-y-1.5 relative flex flex-col justify-between
                        border-l-2
                        {{ $song->status === 'published' ? 'border-l-green-500/70' : ($song->status === 'pending' ? 'border-l-amber-400/70' : ($song->status === 'rejected' ? 'border-l-red-500/70' : 'border-l-svara-purple/70')) }}">

                {{-- Cover Image & Play Overlay --}}
                <div class="relative aspect-square rounded-xl overflow-hidden mb-3 bg-dark-base">
                    <img src="{{ $song->cover_url }}" alt="{{ $song->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black/45 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-[2px]">
                        <button data-audio-url="{{ $song->audio_url }}"
                                data-song-id="{{ $song->id }}"
                                data-song-title="{{ $song->title }}"
                                data-song-artist="{{ $song->artist_name }}"
                                data-song-cover="{{ $song->cover_url }}"
                                class="w-12 h-12 rounded-full bg-svara-purple text-white flex items-center justify-center shadow-xl shadow-purple-600/50 hover:scale-110 transition-transform animate-pulse-glow">
                            <i data-lucide="play" class="w-6 h-6 fill-white ml-0.5"></i>
                        </button>
                    </div>
                    {{-- Genre badge --}}
                    <span class="absolute top-2 right-2 px-2 py-0.5 rounded-lg text-[10px] font-bold bg-dark-base/80 text-svara-cyan backdrop-blur-sm border border-svara-cyan/30">
                        {{ $song->genre }}
                    </span>
                    {{-- Duration badge if available --}}
                    @if(!empty($song->duration))
                    <span class="absolute bottom-2 left-2 px-2 py-0.5 rounded-md text-[10px] font-semibold bg-black/60 text-svara-muted backdrop-blur-sm">
                        {{ gmdate('i:s', $song->duration) }}
                    </span>
                    @endif
                </div>

                {{-- Song Details --}}
                <div>
                    <a href="{{ route('songs.show', $song->slug) }}" class="font-bold text-white text-sm hover:text-svara-cyan transition truncate block">
                        {{ $song->title }}
                    </a>
                    <a href="{{ route('musicians.show', $song->musician_id) }}" class="text-xs text-svara-muted hover:text-white transition truncate block mt-0.5">
                        {{ $song->artist_name }}
                    </a>
                </div>

                {{-- Footer: Rating & Plays --}}
                <div class="flex items-center justify-between mt-3 pt-3 border-t border-dark-border/50 text-[11px] text-svara-muted">
                    <span class="flex items-center gap-1 text-amber-400 font-semibold">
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
    </section>
    @endif

    {{-- ── Latest Releases (Daftar Lagu Terbaru) ───────────────────────── --}}
    <section>
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-white tracking-wide flex items-center gap-2">
                    <i data-lucide="zap" class="w-5 h-5 text-svara-cyan"></i>
                    Rilis Lagu Terbaru
                </h2>
                <p class="text-xs text-svara-muted mt-0.5">Karya original segar yang baru saja lolos kurasi publikasi</p>
            </div>
            <a href="{{ route('explore', ['sort' => 'latest']) }}" class="text-xs font-semibold text-svara-cyan hover:underline flex items-center gap-1 shrink-0">
                <span>Eksplorasi Semua</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($latestSongs as $song)
            <div class="group bg-dark-card hover:bg-dark-hover border border-dark-border hover:border-svara-purple/45 rounded-2xl p-3 flex items-center justify-between gap-4 transition-all duration-200 hover:shadow-lg hover:shadow-purple-900/15">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="relative w-14 h-14 rounded-xl overflow-hidden flex-shrink-0 bg-dark-base">
                        <img src="{{ $song->cover_url }}" alt="{{ $song->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <button data-audio-url="{{ $song->audio_url }}"
                                data-song-id="{{ $song->id }}"
                                data-song-title="{{ $song->title }}"
                                data-song-artist="{{ $song->artist_name }}"
                                data-song-cover="{{ $song->cover_url }}"
                                class="absolute inset-0 bg-black/55 opacity-0 hover:opacity-100 flex items-center justify-center transition-opacity text-white">
                            <i data-lucide="play" class="w-5 h-5 fill-white"></i>
                        </button>
                    </div>
                    <div class="overflow-hidden">
                        <a href="{{ route('songs.show', $song->slug) }}" class="font-bold text-white text-sm hover:text-svara-purple transition truncate block">
                            {{ $song->title }}
                        </a>
                        <div class="text-xs text-svara-muted truncate mt-0.5">
                            {{ $song->artist_name }}
                            &bull;
                            <span class="text-svara-cyan">{{ $song->genre }}</span>
                            @if(!empty($song->duration))
                            &bull; <span class="text-svara-muted/70">{{ gmdate('i:s', $song->duration) }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 flex-shrink-0">
                    <span class="text-xs font-semibold text-amber-400 flex items-center gap-1">
                        <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i>
                        {{ number_format($song->average_rating ?? 5.0, 1) }}
                    </span>
                    <button data-audio-url="{{ $song->audio_url }}"
                            data-song-id="{{ $song->id }}"
                            data-song-title="{{ $song->title }}"
                            data-song-artist="{{ $song->artist_name }}"
                            data-song-cover="{{ $song->cover_url }}"
                            class="w-9 h-9 rounded-xl bg-dark-base hover:bg-svara-purple text-svara-muted hover:text-white flex items-center justify-center transition-colors">
                        <i data-lucide="play" class="w-4 h-4 fill-current ml-0.5"></i>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- ── Musisi Pilihan Section ────────────────────────────────────────── --}}
    @if($musicians->count() > 0)
    <section>
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-white tracking-wide flex items-center gap-2">
                    <i data-lucide="mic-2" class="w-5 h-5 text-indigo-400"></i>
                    Musisi Berbakat
                </h2>
                <p class="text-xs text-svara-muted mt-0.5">Pencipta karya di balik melodi-melodi istimewa</p>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
            @foreach($musicians as $m)
            <a href="{{ route('musicians.show', $m->id) }}"
               class="group bg-dark-card hover:bg-dark-hover border border-dark-border hover:border-svara-purple/50 rounded-2xl p-4 text-center transition-all duration-200 hover:-translate-y-1.5 hover:shadow-lg hover:shadow-purple-900/20">
                <div class="relative w-20 h-20 mx-auto rounded-full overflow-hidden mb-3 border-2 border-svara-purple/30 group-hover:border-svara-cyan transition-colors shadow-lg">
                    <img src="{{ $m->avatar_url }}"
                         alt="{{ $m->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                </div>
                <div class="font-bold text-white text-xs truncate group-hover:text-svara-cyan transition">{{ $m->name }}</div>
                <div class="text-[10px] text-svara-muted truncate mt-0.5">{{ $m->location ?? 'Indonesia' }}</div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ── Cara Kerja Platform ───────────────────────────────────────────── --}}
    <section class="bg-dark-card border border-dark-border rounded-3xl p-8 sm:p-14 relative overflow-hidden">
        {{-- Background decoration --}}
        <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-svara-purple/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-0 top-0 w-60 h-60 bg-svara-cyan/8 rounded-full blur-3xl pointer-events-none"></div>

        <div class="text-center max-w-xl mx-auto mb-12 relative z-10">
            <span class="inline-flex items-center gap-1.5 text-xs uppercase font-bold text-svara-cyan tracking-widest bg-svara-cyan/10 border border-svara-cyan/20 px-3 py-1.5 rounded-full mb-3">
                <i data-lucide="git-branch" class="w-3.5 h-3.5"></i>
                Alur Sistem
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white mt-2">Bagaimana SVARA Bekerja?</h2>
            <p class="text-sm text-svara-muted mt-3 leading-relaxed">
                Platform kurasi transparan untuk memastikan orisinalitas dan kualitas karya setiap musisi.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative z-10">

            {{-- Step 1 --}}
            <div class="relative step-connector bg-gradient-to-b from-dark-base/80 to-dark-base/40 border border-dark-border hover:border-svara-purple/50 p-7 rounded-2xl transition-all duration-300 group hover:-translate-y-1 hover:shadow-xl hover:shadow-purple-900/20">
                <div class="absolute -top-3 -right-3 text-[5rem] font-black text-svara-purple/8 leading-none select-none pointer-events-none">01</div>
                <div class="relative w-14 h-14 rounded-2xl bg-svara-purple/20 border border-svara-purple/30 flex items-center justify-center mb-5 group-hover:bg-svara-purple/30 group-hover:scale-110 transition-all shadow-lg shadow-purple-600/20">
                    <i data-lucide="upload-cloud" class="w-7 h-7 text-svara-purple"></i>
                    <div class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-svara-purple text-white text-[10px] font-black flex items-center justify-center shadow-lg">1</div>
                </div>
                <h3 class="font-extrabold text-white text-lg mb-2">Ajukan Lagu &amp; Lisensi</h3>
                <p class="text-sm text-svara-muted leading-relaxed">
                    Musisi mengunggah audio berkualitas tinggi, cover seni, serta mengisi deklarasi kepemilikan hak cipta atas karya yang diajukan.
                </p>
            </div>

            {{-- Step 2 --}}
            <div class="relative step-connector bg-gradient-to-b from-dark-base/80 to-dark-base/40 border border-dark-border hover:border-amber-400/50 p-7 rounded-2xl transition-all duration-300 group hover:-translate-y-1 hover:shadow-xl hover:shadow-amber-900/20">
                <div class="absolute -top-3 -right-3 text-[5rem] font-black text-amber-400/8 leading-none select-none pointer-events-none">02</div>
                <div class="relative w-14 h-14 rounded-2xl bg-amber-500/20 border border-amber-400/30 flex items-center justify-center mb-5 group-hover:bg-amber-500/30 group-hover:scale-110 transition-all shadow-lg shadow-amber-600/20">
                    <i data-lucide="search-check" class="w-7 h-7 text-amber-400"></i>
                    <div class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-amber-500 text-white text-[10px] font-black flex items-center justify-center shadow-lg">2</div>
                </div>
                <h3 class="font-extrabold text-white text-lg mb-2">Kurasi oleh Tim Admin</h3>
                <p class="text-sm text-svara-muted leading-relaxed">
                    Admin mendengarkan audio, memeriksa keabsahan metadata, serta memberikan keputusan (setuju, tolak, atau permintaan revisi).
                </p>
            </div>

            {{-- Step 3 --}}
            <div class="relative bg-gradient-to-b from-dark-base/80 to-dark-base/40 border border-dark-border hover:border-svara-cyan/50 p-7 rounded-2xl transition-all duration-300 group hover:-translate-y-1 hover:shadow-xl hover:shadow-cyan-900/20">
                <div class="absolute -top-3 -right-3 text-[5rem] font-black text-svara-cyan/8 leading-none select-none pointer-events-none">03</div>
                <div class="relative w-14 h-14 rounded-2xl bg-svara-cyan/20 border border-svara-cyan/30 flex items-center justify-center mb-5 group-hover:bg-svara-cyan/30 group-hover:scale-110 transition-all shadow-lg shadow-cyan-600/20">
                    <i data-lucide="badge-check" class="w-7 h-7 text-svara-cyan"></i>
                    <div class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-svara-cyan text-dark-base text-[10px] font-black flex items-center justify-center shadow-lg">3</div>
                </div>
                <h3 class="font-extrabold text-white text-lg mb-2">Publikasi &amp; Sertifikat PDF</h3>
                <p class="text-sm text-svara-muted leading-relaxed">
                    Lagu disiarkan ke publik, pendengar dapat memberi rating &amp; komentar, serta musisi dapat mengunduh bukti persetujuan publikasi.
                </p>
            </div>

        </div>

        {{-- Bottom CTA --}}
        <div class="text-center mt-10 relative z-10">
            <a href="{{ route('register') }}"
               class="inline-flex items-center gap-2.5 bg-gradient-to-r from-svara-purple to-svara-cyan text-white font-bold px-8 py-4 rounded-2xl hover:opacity-90 shadow-xl shadow-purple-600/30 transition-all hover:-translate-y-0.5 text-sm">
                <i data-lucide="rocket" class="w-4 h-4"></i>
                Mulai Perjalanan Musikmu
            </a>
        </div>
    </section>

</div>
@endsection
