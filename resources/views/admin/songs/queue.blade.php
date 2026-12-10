@extends('layouts.admin')

@section('title', 'Antrean Kurasi Pengajuan — SVARA')
@section('page_title', 'Antrean Kurasi Pengajuan Lagu Masuk')

@section('content')
<div class="space-y-6 max-w-6xl">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-white">Antrean Kurasi Pengajuan</h1>
            <p class="text-xs text-svara-muted mt-1">Daftar pengajuan karya musik yang memerlukan verifikasi manual oleh tim kurator</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30">
            {{ $songs->total() }} Menunggu Tindakan
        </span>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-dark-base/80 border-b border-dark-border text-svara-muted uppercase text-[10px] tracking-wider font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Karya Musik</th>
                        <th class="py-3.5 px-4">Musisi Pengaju</th>
                        <th class="py-3.5 px-4">Genre</th>
                        <th class="py-3.5 px-4">Lisensi Diajukan</th>
                        <th class="py-3.5 px-4">Tanggal Masuk</th>
                        <th class="py-3.5 px-4 text-right">Aksi Kurasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                    @forelse($songs as $song)
                    <tr class="hover:bg-dark-hover/50 transition">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $song->cover_url }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                                <div>
                                    <span class="font-bold text-white block">{{ $song->title }}</span>
                                    <span class="text-[11px] text-svara-muted font-mono">
                                        {{ $song->transactions->first()->transaction_number ?? 'TXN-BARU' }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="font-semibold text-white">{{ $song->artist_name }}</div>
                            <div class="text-[11px] text-svara-muted">{{ $song->musician->email ?? '-' }}</div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2 py-0.5 rounded-md bg-dark-base text-svara-cyan font-semibold text-[11px]">
                                {{ $song->genre }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted text-[11px]">
                            {{ $song->license_type ?? 'Lisensi Platform' }}
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted text-[11px]">
                            {{ $song->created_at->diffForHumans() }}
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('admin.songs.show', $song->id) }}" class="inline-flex items-center gap-1.5 bg-amber-500 hover:bg-amber-400 text-dark-base text-xs font-bold px-3 py-1.5 rounded-xl transition shadow">
                                <i data-lucide="headphones" class="w-3.5 h-3.5"></i>
                                <span>Periksa & Kurasi</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-xs text-svara-muted">
                            🎉 Semua pengajuan telah selesai diperiksa! Tidak ada lagu pending saat ini.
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
