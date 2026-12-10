@extends('layouts.musician')

@section('title', 'Studio Musisi — SVARA')
@section('page_title', 'Ringkasan Studio Musisi')

@section('content')
<div class="space-y-8 max-w-6xl">

    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-purple-950/80 via-dark-card to-dark-base border border-svara-purple/30 rounded-3xl p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-6 shadow-xl relative overflow-hidden">
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-svara-purple/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-32 -bottom-16 w-48 h-48 bg-svara-cyan/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="flex items-center gap-4 z-10">
            <img src="{{ auth()->user()->avatar_url }}"
                 alt="{{ auth()->user()->name }}"
                 class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover border-2 border-svara-purple/40 shadow-xl shadow-purple-900/30 flex-shrink-0">
            <div class="space-y-1">
                <span class="text-xs uppercase font-bold text-svara-cyan tracking-wider">Portal Studio Musisi</span>
                <h1 class="text-xl sm:text-2xl font-extrabold text-white">{{ auth()->user()->name }}</h1>
                <p class="text-xs text-svara-muted max-w-sm hidden sm:block">
                    Kelola katalog musik, pantau status kurasi, dan unduh bukti publikasi resmi.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-3 z-10 flex-shrink-0">
            <a href="{{ route('musician.songs.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-svara-purple to-svara-cyan text-white text-xs font-bold px-5 py-3 rounded-xl shadow-lg shadow-purple-600/30 hover:opacity-90 transition transform hover:-translate-y-0.5">
                <i data-lucide="upload" class="w-4 h-4"></i>
                <span>Ajukan Lagu Baru</span>
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">

        <!-- Total Songs -->
        <div class="bg-dark-card border border-dark-border p-5 rounded-2xl relative overflow-hidden hover:border-svara-purple/40 transition-colors">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-svara-purple rounded-l-2xl"></div>
            <div class="flex items-center justify-between text-svara-muted mb-3">
                <span class="text-xs font-medium uppercase tracking-wider">Total Karya</span>
                <div class="w-8 h-8 rounded-lg bg-svara-purple/15 flex items-center justify-center">
                    <i data-lucide="music" class="w-4 h-4 text-svara-purple"></i>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-white">{{ $stats['total'] }}</div>
            <div class="text-[11px] text-svara-muted mt-1">Karya terdaftar</div>
        </div>

        <!-- Published Songs -->
        <div class="bg-dark-card border border-dark-border p-5 rounded-2xl relative overflow-hidden hover:border-emerald-500/40 transition-colors">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-emerald-400 rounded-l-2xl"></div>
            <div class="flex items-center justify-between text-emerald-400 mb-3">
                <span class="text-xs font-medium uppercase tracking-wider">Terbit</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-500/15 flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400"></i>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-white">{{ $stats['published'] }}</div>
            <div class="text-[11px] text-emerald-400 mt-1">Disiarkan ke publik</div>
            @if($stats['total'] > 0)
            <div class="mt-3 w-full bg-dark-base h-1.5 rounded-full overflow-hidden">
                <div class="h-full bg-emerald-400 rounded-full transition-all" style="width: {{ round(($stats['published'] / max(1,$stats['total'])) * 100) }}%"></div>
            </div>
            @endif
        </div>

        <!-- Pending Curation -->
        <div class="bg-dark-card border border-dark-border p-5 rounded-2xl relative overflow-hidden hover:border-amber-500/40 transition-colors">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-amber-400 rounded-l-2xl"></div>
            <div class="flex items-center justify-between text-amber-400 mb-3">
                <span class="text-xs font-medium uppercase tracking-wider">Kurasi</span>
                <div class="w-8 h-8 rounded-lg bg-amber-500/15 flex items-center justify-center">
                    <i data-lucide="clock" class="w-4 h-4 text-amber-400"></i>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-white">{{ $stats['pending'] }}</div>
            <div class="text-[11px] text-amber-400 mt-1">Menunggu review admin</div>
            @if($stats['pending'] > 0)
            <div class="mt-2">
                <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-amber-400 bg-amber-500/10 border border-amber-500/20 px-2 py-0.5 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span> Sedang Diproses
                </span>
            </div>
            @endif
        </div>

        <!-- Rejected / Revision -->
        <div class="bg-dark-card border border-dark-border p-5 rounded-2xl relative overflow-hidden hover:border-rose-500/40 transition-colors">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-rose-400 rounded-l-2xl"></div>
            <div class="flex items-center justify-between text-rose-400 mb-3">
                <span class="text-xs font-medium uppercase tracking-wider">Tindakan</span>
                <div class="w-8 h-8 rounded-lg bg-rose-500/15 flex items-center justify-center">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-400"></i>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-white">{{ $stats['rejected'] }}</div>
            <div class="text-[11px] text-rose-400 mt-1">Ditolak / minta revisi</div>
        </div>
    </div>

    <!-- Two Columns: Recent Songs & Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Recent Songs -->
        <div class="bg-dark-card border border-dark-border rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-white text-base flex items-center gap-2">
                    <i data-lucide="disc-3" class="w-4 h-4 text-svara-purple"></i>
                    <span>Karya Terbaru Diajukan</span>
                </h3>
                <a href="{{ route('musician.songs.index') }}" class="text-xs font-semibold text-svara-cyan hover:underline">Semua Karya &rarr;</a>
            </div>

            <div class="space-y-3">
                @forelse($recentSongs as $song)
                <div class="bg-dark-base/50 border border-dark-border/60 p-3 rounded-xl flex items-center justify-between gap-3 hover:border-svara-purple/30 transition-colors">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <img src="{{ $song->cover_url }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0 border border-dark-border">
                        <div class="overflow-hidden">
                            <a href="{{ route('musician.songs.show', $song->id) }}" class="font-bold text-white text-xs hover:text-svara-purple truncate block">
                                {{ $song->title }}
                            </a>
                            <div class="text-[11px] text-svara-muted">{{ $song->genre }} &bull; {{ $song->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    <div class="flex-shrink-0">
                        @if($song->status == 'published')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Terbit</span>
                        @elseif(in_array($song->status, ['pending_review', 'under_review']))
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20 flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span> Kurasi</span>
                        @elseif($song->status == 'revision_required')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span> Revisi</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20 flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span> Ditolak</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-xs text-svara-muted">
                    <div class="w-12 h-12 rounded-full bg-dark-base border border-dark-border flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="music" class="w-5 h-5 text-svara-muted"></i>
                    </div>
                    Belum ada lagu yang diajukan. <a href="{{ route('musician.songs.create') }}" class="text-svara-cyan hover:underline">Mulai ajukan lagu sekarang</a>.
                </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-dark-card border border-dark-border rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-white text-base flex items-center gap-2">
                    <i data-lucide="receipt" class="w-4 h-4 text-svara-cyan"></i>
                    <span>Riwayat Transaksi Lisensi</span>
                </h3>
                <a href="{{ route('musician.transactions.index') }}" class="text-xs font-semibold text-svara-cyan hover:underline">Semua Transaksi &rarr;</a>
            </div>

            <div class="space-y-3">
                @forelse($recentTransactions as $tx)
                <div class="bg-dark-base/50 border border-dark-border/60 p-3 rounded-xl flex items-center justify-between gap-3 hover:border-svara-cyan/20 transition-colors">
                    <div class="overflow-hidden">
                        <div class="font-mono text-xs font-bold text-svara-cyan">{{ $tx->transaction_number }}</div>
                        <div class="text-[11px] text-svara-muted truncate">{{ $tx->song->title ?? 'Lagu' }} &bull; {{ $tx->created_at->format('d/m/Y') }}</div>
                    </div>
                    <div class="flex-shrink-0">
                        @if($tx->status == 'approved')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Disetujui</span>
                        @elseif($tx->status == 'submitted')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">Diajukan</span>
                        @elseif($tx->status == 'revision_required')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-indigo-500/10 text-indigo-400 border border-indigo-500/20">Revisi</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-500/10 text-rose-400 border border-rose-500/20">Ditolak</span>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-xs text-svara-muted">
                    <div class="w-12 h-12 rounded-full bg-dark-base border border-dark-border flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="file-text" class="w-5 h-5 text-svara-muted"></i>
                    </div>
                    Belum ada riwayat transaksi lisensi.
                </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
