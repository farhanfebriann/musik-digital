@extends('layouts.admin')

@section('title', 'Moderasi Komentar — SVARA Admin')
@section('page_title', 'Moderasi Komentar & Interaksi Pengguna')

@section('content')
<div class="space-y-6 max-w-6xl">
    <div>
        <h1 class="text-xl font-bold text-white">Moderasi Komentar</h1>
        <p class="text-xs text-svara-muted mt-1">Periksa dan kelola komentar publik untuk menjaga etika dan keamanan komunitas musik SVARA</p>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-dark-base/80 border-b border-dark-border text-svara-muted uppercase text-[10px] tracking-wider font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Pengirim</th>
                        <th class="py-3.5 px-4">Lagu Tujuan</th>
                        <th class="py-3.5 px-4">Isi Komentar</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Waktu</th>
                        <th class="py-3.5 px-4 text-right">Moderasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                    @forelse($comments as $c)
                    <tr class="hover:bg-dark-hover/50 transition">
                        <td class="py-3.5 px-4 font-bold text-white whitespace-nowrap">
                            {{ $c->author_name }}
                        </td>
                        <td class="py-3.5 px-4 text-svara-cyan font-medium whitespace-nowrap">
                            {{ $c->song->title ?? 'Lagu Terhapus' }}
                        </td>
                        <td class="py-3.5 px-4 text-svara-text max-w-sm">
                            <p class="truncate">{{ e($c->content) }}</p>
                        </td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            @if($c->is_approved)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-400">Aktif</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-400">Disembunyikan</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted text-[11px] whitespace-nowrap">
                            {{ $c->created_at->diffForHumans() }}
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-2">
                                <form action="{{ route('admin.comments.toggle', $c->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" title="{{ $c->is_approved ? 'Sembunyikan' : 'Tampilkan' }}" class="p-1.5 rounded-lg bg-dark-base hover:bg-dark-hover text-svara-muted hover:text-white transition">
                                        <i data-lucide="{{ $c->is_approved ? 'eye-off' : 'eye' }}" class="w-4 h-4"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.comments.destroy', $c->id) }}" method="POST" onsubmit="return confirm('Hapus permanen komentar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus" class="p-1.5 rounded-lg bg-dark-base hover:bg-rose-500/20 text-rose-400 transition">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-svara-muted">
                            Belum ada komentar untuk dimoderasi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($comments->hasPages())
        <div class="p-4 border-t border-dark-border">
            {{ $comments->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
