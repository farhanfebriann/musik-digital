@extends('layouts.admin')

@section('title', 'Manajemen Transaksi Lisensi ??? SVARA Admin')
@section('page_title', 'Manajemen Transaksi Pengajuan Lisensi')

@section('content')
<div class="space-y-6 max-w-6xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white">Transaksi Pengajuan Lisensi</h1>
            <p class="text-xs text-svara-muted mt-1">Audit log seluruh transaksi proses kurasi dan penerbitan izin lagu</p>
        </div>

        <form action="{{ route('admin.transactions.index') }}" method="GET" class="flex items-center gap-3">
            <select name="status" onchange="this.form.submit()" class="bg-dark-card text-white text-xs px-3 py-2 rounded-xl border border-dark-border">
                <option value="">Semua Status</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui (Approved)</option>
                <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Diajukan (Submitted)</option>
                <option value="revision_required" {{ request('status') == 'revision_required' ? 'selected' : '' }}>Perlu Revisi</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak (Rejected)</option>
            </select>
        </form>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-dark-base/80 border-b border-dark-border text-svara-muted uppercase text-[10px] tracking-wider font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Nomor Transaksi</th>
                        <th class="py-3.5 px-4">Karya Musik</th>
                        <th class="py-3.5 px-4">Musisi</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Tanggal Masuk</th>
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
                            {{ $tx->song->title ?? 'N/A' }}
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted">
                            {{ $tx->musician->name ?? 'User' }}
                        </td>
                        <td class="py-3.5 px-4">
                            @if($tx->status == 'approved')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-400">Disetujui</span>
                            @elseif($tx->status == 'submitted')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-400">Diajukan</span>
                            @elseif($tx->status == 'revision_required')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-500/15 text-indigo-400">Revisi</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/15 text-rose-400">Ditolak</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted text-[11px]">
                            {{ $tx->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('admin.transactions.show', $tx->id) }}" class="inline-flex items-center gap-1 bg-dark-base hover:bg-dark-hover border border-dark-border text-white text-[11px] font-semibold px-3 py-1.5 rounded-xl transition">
                                <span>Detail</span>
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-svara-muted">
                            Belum ada riwayat transaksi lisensi.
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

