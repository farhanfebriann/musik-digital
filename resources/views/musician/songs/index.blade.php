@extends('layouts.musician')

@section('title', 'Katalog Karya Saya â€” SVARA')
@section('page_title', 'Katalog Karya Musik Saya')

@section('content')
<div class="space-y-6 max-w-6xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white">Daftar Pengajuan Lagu</h1>
            <p class="text-xs text-svara-muted mt-1">Pantau status kurasi setiap karya yang pernah Anda ajukan</p>
        </div>
        <a href="{{ route('musician.songs.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-svara-purple to-svara-cyan hover:opacity-95 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-lg transition">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Ajukan Lagu Baru</span>
        </a>
    </div>

    <!-- Songs Table / Card List -->
    <div class="bg-dark-card border border-dark-border rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-dark-base/80 border-b border-dark-border text-svara-muted uppercase text-[10px] tracking-wider font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Karya</th>
                        <th class="py-3.5 px-4">Genre</th>
                        <th class="py-3.5 px-4">Status Kurasi</th>
                        <th class="py-3.5 px-4">Rating & Putar</th>
                        <th class="py-3.5 px-4">Tanggal Pengajuan</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                    @forelse($songs as $song)
                    <tr class="hover:bg-dark-hover/50 transition">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $song->cover_url }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                                <div>
                                    <a href="{{ route('musician.songs.show', $song->id) }}" class="font-bold text-white hover:text-svara-purple truncate block max-w-xs">
                                        {{ $song->title }}
                                    </a>
                                    <span class="text-[11px] text-svara-muted font-mono">
                                        {{ $song->transactions->first()->transaction_number ?? 'TXN-N/A' }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2 py-0.5 rounded-md bg-dark-base text-svara-cyan font-semibold text-[11px]">
                                {{ $song->genre }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            @if($song->status == 'published')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Terbit Publik
                                </span>
                            @elseif(in_array($song->status, ['pending_review', 'under_review']))
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span> Dalam Kurasi
                                </span>
                            @elseif($song->status == 'revision_required')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-500/15 text-indigo-400 border border-indigo-500/30">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-400"></span> Perlu Revisi
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-500/15 text-rose-400 border border-rose-500/30">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span> Ditolak
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted">
                            @if($song->status == 'published')
                                <div class="flex items-center gap-2">
                                    <span class="text-amber-400 font-bold">â˜… {{ number_format($song->average_rating ?? 5.0, 1) }}</span>
                                    <span>&bull;</span>
                                    <span>{{ number_format($song->plays_count) }}x</span>
                                </div>
                            @else
                                <span class="text-[11px] italic text-svara-muted/60">Belum dipublikasi</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted text-[11px]">
                            {{ $song->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('musician.songs.show', $song->id) }}" class="inline-flex items-center gap-1 bg-dark-base hover:bg-dark-hover border border-dark-border text-white text-[11px] font-semibold px-3 py-1.5 rounded-xl transition">
                                <span>Detail</span>
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-svara-muted">
                            Anda belum mengajukan karya lagu. <a href="{{ route('musician.songs.create') }}" class="text-svara-cyan hover:underline font-bold">Mulai ajukan karya pertama Anda</a>.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($songs->hasPages())
        <div class="p-4 border-t border-dark-border">
            {{ $songs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

