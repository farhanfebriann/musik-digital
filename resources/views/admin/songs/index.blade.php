@extends('layouts.admin')

@section('title', 'Katalog Semua Lagu ??? SVARA Admin')
@section('page_title', 'Katalog Semua Lagu di Platform')

@section('content')
<div class="space-y-6 max-w-6xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white">Semua Karya Musik Terdaftar</h1>
            <p class="text-xs text-svara-muted mt-1">Kelola dan pantau seluruh status lagu di database SVARA</p>
        </div>

        <!-- Filter form -->
        <form action="{{ route('admin.songs.index') }}" method="GET" class="flex items-center gap-3">
            <select name="status" onchange="this.form.submit()" class="bg-dark-card text-white text-xs px-3 py-2 rounded-xl border border-dark-border">
                <option value="">Semua Status</option>
                <option value="published" {{ $status == 'published' ? 'selected' : '' }}>Terbit Publik</option>
                <option value="pending_review" {{ $status == 'pending_review' ? 'selected' : '' }}>Menunggu Kurasi</option>
                <option value="revision_required" {{ $status == 'revision_required' ? 'selected' : '' }}>Perlu Revisi</option>
                <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </form>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-dark-base/80 border-b border-dark-border text-svara-muted uppercase text-[10px] tracking-wider font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Lagu</th>
                        <th class="py-3.5 px-4">Musisi</th>
                        <th class="py-3.5 px-4">Genre</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Rating</th>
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
                                    <span class="font-bold text-white block">{{ $song->title }}</span>
                                    <span class="text-[11px] text-svara-muted">{{ $song->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-white font-medium">
                            {{ $song->artist_name }}
                        </td>
                        <td class="py-3.5 px-4 text-svara-cyan font-semibold">
                            {{ $song->genre }}
                        </td>
                        <td class="py-3.5 px-4">
                            @if($song->status == 'published')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-400">Terbit</span>
                            @elseif(in_array($song->status, ['pending_review', 'under_review']))
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-400">Kurasi</span>
                            @elseif($song->status == 'revision_required')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-500/15 text-indigo-400">Revisi</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/15 text-rose-400">Ditolak</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-amber-400 font-bold">
                            ??? {{ number_format($song->average_rating ?? 5.0, 1) }}
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('admin.songs.show', $song->id) }}" class="inline-flex items-center gap-1 bg-dark-base hover:bg-dark-hover border border-dark-border text-white text-[11px] font-semibold px-3 py-1.5 rounded-xl transition">
                                <span>Kelola</span>
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-svara-muted">
                            Tidak ada lagu ditemukan.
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

