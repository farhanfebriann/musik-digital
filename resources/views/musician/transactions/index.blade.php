@extends('layouts.musician')

@section('title', 'Transaksi Pengajuan Lisensi — SVARA')
@section('page_title', 'Riwayat Transaksi Pengajuan Lisensi')

@section('content')
<div class="space-y-6 max-w-6xl">
    <div>
        <h1 class="text-xl font-bold text-white">Transaksi Pengajuan Lisensi</h1>
        <p class="text-xs text-svara-muted mt-1">Pencatatan resmi proses administrasi pengajuan lisensi publikasi karya musik</p>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-dark-base/80 border-b border-dark-border text-svara-muted uppercase text-[10px] tracking-wider font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Nomor Transaksi</th>
                        <th class="py-3.5 px-4">Judul Lagu</th>
                        <th class="py-3.5 px-4">Jenis Pengajuan</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Tanggal Pengajuan</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                    @forelse($transactions as $tx)
                    <tr class="hover:bg-dark-hover/50 transition">
                        <td class="py-3.5 px-4 font-mono font-bold text-svara-cyan">
                            {{ $tx->transaction_number }}
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-white">
                            {{ $tx->song->title ?? 'Lagu Dihapus' }}
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted">
                            {{ ucwords(str_replace('_', ' ', $tx->submission_type)) }}
                        </td>
                        <td class="py-3.5 px-4">
                            @if($tx->status == 'approved')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">Disetujui</span>
                            @elseif($tx->status == 'submitted')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30">Diajukan</span>
                            @elseif($tx->status == 'under_review')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-500/15 text-purple-400 border border-purple-500/30">Ditinjau</span>
                            @elseif($tx->status == 'revision_required')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-500/15 text-indigo-400 border border-indigo-500/30">Perlu Revisi</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/15 text-rose-400 border border-rose-500/30">Ditolak</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted text-[11px]">
                            {{ $tx->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('musician.transactions.show', $tx->id) }}" class="inline-flex items-center gap-1 bg-dark-base hover:bg-dark-hover border border-dark-border text-white text-[11px] font-semibold px-3 py-1.5 rounded-xl transition">
                                <span>Lihat Detail</span>
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-svara-muted">
                            Belum ada riwayat transaksi pengajuan lisensi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
        <div class="p-4 border-t border-dark-border">
            {{ $transactions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
