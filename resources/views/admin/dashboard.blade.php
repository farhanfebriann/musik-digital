@extends('layouts.admin')

@section('title', 'Dashboard Kurasi Admin — SVARA')
@section('page_title', 'Ringkasan Kurasi & Platform')

@section('content')
<div class="space-y-8 max-w-6xl">

    <!-- Top Hero Banner -->
    <div class="bg-gradient-to-r from-amber-600/30 via-dark-card to-dark-base border border-amber-500/30 rounded-3xl p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-6 shadow-2xl relative overflow-hidden">
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="space-y-2 text-center sm:text-left z-10">
            <span class="text-xs uppercase font-bold text-amber-400 tracking-wider">Pusat Kurasi Platform</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Dashboard Kurasi & Kelayakan Karya</h1>
            <p class="text-xs text-svara-muted max-w-lg leading-relaxed">
                Pantau verifikasi hak cipta, dengarkan audio calon rilis, dan kelola penerbitan sertifikat publikasi secara aman.
            </p>
        </div>
        <a href="{{ route('admin.songs.queue') }}" class="bg-amber-500 hover:bg-amber-400 text-dark-base font-bold text-xs px-6 py-3.5 rounded-xl shadow-lg shadow-amber-500/20 transition flex items-center gap-2 flex-shrink-0 z-10 transform hover:-translate-y-0.5">
            <i data-lucide="headphones" class="w-4 h-4"></i>
            <span>Mulai Kurasi Antrean ({{ $stats['pending'] }})</span>
        </a>
    </div>

    <!-- 4 Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Assets / Songs -->
        <div class="bg-dark-card border border-dark-border p-5 rounded-2xl relative overflow-hidden hover:border-svara-purple/40 transition-colors">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-svara-purple rounded-l-2xl"></div>
            <div class="flex items-center justify-between text-svara-muted mb-2">
                <span class="text-xs font-medium uppercase tracking-wider">Total Karya</span>
                <div class="w-8 h-8 rounded-lg bg-svara-purple/15 flex items-center justify-center">
                    <i data-lucide="disc" class="w-4 h-4 text-svara-purple"></i>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-white">{{ $stats['total_songs'] }}</div>
            <div class="text-[11px] text-svara-muted mt-1">Seluruh katalog database</div>
        </div>

        <!-- Published -->
        <div class="bg-dark-card border border-emerald-500/20 p-5 rounded-2xl relative overflow-hidden hover:border-emerald-500/40 transition-colors">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-emerald-400 rounded-l-2xl"></div>
            <div class="flex items-center justify-between text-emerald-400 mb-2">
                <span class="text-xs font-medium uppercase tracking-wider">Karya Terbit</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-500/15 flex items-center justify-center">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-400"></i>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-emerald-400">{{ $stats['published'] }}</div>
            <div class="text-[11px] text-svara-muted mt-1">
                {{ $stats['total_songs'] > 0 ? round(($stats['published'] / $stats['total_songs']) * 100, 1) : 0 }}% dari seluruh katalog
            </div>
        </div>

        <!-- Pending Review -->
        <div class="bg-dark-card border border-amber-500/20 p-5 rounded-2xl relative overflow-hidden hover:border-amber-500/40 transition-colors">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-amber-400 rounded-l-2xl"></div>
            <div class="flex items-center justify-between text-amber-400 mb-2">
                <span class="text-xs font-medium uppercase tracking-wider">Antrean Kurasi</span>
                <div class="w-8 h-8 rounded-lg bg-amber-500/15 flex items-center justify-center">
                    <i data-lucide="clock" class="w-4 h-4 text-amber-400"></i>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-amber-400">{{ $stats['pending'] }}</div>
            <div class="text-[11px] text-svara-muted mt-1 flex items-center gap-1.5">
                @if($stats['pending'] > 0)
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                    <span class="text-amber-400 font-semibold">Perlu tindakan review</span>
                @else
                    <span>Semua karya terkurasi</span>
                @endif
            </div>
        </div>

        <!-- Rejected / Blocked -->
        <div class="bg-dark-card border border-rose-500/20 p-5 rounded-2xl relative overflow-hidden hover:border-rose-500/40 transition-colors">
            <div class="absolute left-0 top-0 bottom-0 w-1 bg-rose-400 rounded-l-2xl"></div>
            <div class="flex items-center justify-between text-rose-400 mb-2">
                <span class="text-xs font-medium uppercase tracking-wider">Ditolak / Blokir</span>
                <div class="w-8 h-8 rounded-lg bg-rose-500/15 flex items-center justify-center">
                    <i data-lucide="ban" class="w-4 h-4 text-rose-400"></i>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-rose-400">{{ $stats['rejected'] }}</div>
            <div class="text-[11px] text-svara-muted mt-1">Tidak memenuhi syarat</div>
        </div>
    </div>

    <!-- Status Ratio Bar -->
    <div class="bg-dark-card border border-dark-border rounded-2xl p-6 space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
            <span class="font-bold text-white uppercase tracking-wider">Distribusi Kelayakan Karya Platform</span>
            <div class="flex items-center gap-4 text-[11px]">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-emerald-400"></span> Disetujui ({{ $stats['published'] }})</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-amber-400"></span> Dalam Kurasi ({{ $stats['pending'] }})</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-rose-500"></span> Ditolak ({{ $stats['rejected'] }})</span>
            </div>
        </div>

        @php
            $tot = max(1, $stats['total_songs']);
            $pctPub = round(($stats['published'] / $tot) * 100);
            $pctPen = round(($stats['pending'] / $tot) * 100);
            $pctRej = round(($stats['rejected'] / $tot) * 100);
        @endphp
        <div class="w-full h-3 rounded-full overflow-hidden flex bg-dark-base">
            <div style="width: {{ $pctPub }}%" class="bg-emerald-400 transition-all" title="Disetujui: {{ $pctPub }}%"></div>
            <div style="width: {{ $pctPen }}%" class="bg-amber-400 transition-all" title="Dalam Kurasi: {{ $pctPen }}%"></div>
            <div style="width: {{ $pctRej }}%" class="bg-rose-500 transition-all" title="Ditolak: {{ $pctRej }}%"></div>
        </div>
    </div>

    <!-- Two Columns: Pending Curation Queue & Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Pending Queue Box -->
        <div class="bg-dark-card border border-dark-border rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-white text-base flex items-center gap-2">
                    <i data-lucide="inbox" class="w-4 h-4 text-amber-400"></i>
                    <span>Antrean Kurasi Mendesak</span>
                </h3>
                <a href="{{ route('admin.songs.queue') }}" class="text-xs font-semibold text-amber-400 hover:underline">Semua Antrean &rarr;</a>
            </div>

            <div class="space-y-3">
                @forelse($pendingSongs as $song)
                <div class="bg-dark-base/60 border border-dark-border/80 p-3.5 rounded-xl flex items-center justify-between gap-3 hover:border-amber-500/30 transition-colors">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <img src="{{ $song->cover_url }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0 border border-dark-border">
                        <div class="overflow-hidden">
                            <div class="font-bold text-white text-xs truncate">{{ $song->title }}</div>
                            <div class="text-[11px] text-svara-muted truncate">{{ $song->artist_name }} &bull; <span class="text-svara-cyan">{{ $song->genre }}</span></div>
                        </div>
                    </div>
                    <a href="{{ route('admin.songs.show', $song->id) }}" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-dark-base text-xs font-bold px-3 py-1.5 rounded-xl transition flex-shrink-0 shadow">
                        <i data-lucide="headphones" class="w-3.5 h-3.5"></i>
                        <span>Periksa</span>
                    </a>
                </div>
                @empty
                <div class="text-center py-8 text-xs text-svara-muted">
                    <div class="w-12 h-12 rounded-full bg-dark-base border border-dark-border flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="check" class="w-5 h-5 text-emerald-400"></i>
                    </div>
                    Antrean kurasi bersih! Seluruh pengajuan karya telah selesai diperiksa.
                </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Transactions Box -->
        <div class="bg-dark-card border border-dark-border rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-white text-base flex items-center gap-2">
                    <i data-lucide="receipt" class="w-4 h-4 text-svara-cyan"></i>
                    <span>Transaksi Lisensi Terbaru</span>
                </h3>
                <a href="{{ route('admin.transactions.index') }}" class="text-xs font-semibold text-svara-cyan hover:underline">Lihat Semua &rarr;</a>
            </div>

            <div class="space-y-3">
                @forelse($recentTransactions as $tx)
                <div class="bg-dark-base/60 border border-dark-border/80 p-3.5 rounded-xl flex items-center justify-between gap-3 hover:border-svara-cyan/30 transition-colors">
                    <div class="overflow-hidden">
                        <div class="font-mono text-xs font-bold text-svara-cyan">{{ $tx->transaction_number }}</div>
                        <div class="text-[11px] text-svara-muted truncate">
                            {{ $tx->song->title ?? 'Lagu' }} &bull; Musisi: {{ $tx->musician->name ?? '-' }}
                        </div>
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
