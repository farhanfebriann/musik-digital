@extends('layouts.musician')

@section('title', 'Detail Transaksi — ' . $transaction->transaction_number)
@section('page_title', 'Detail Transaksi: ' . $transaction->transaction_number)

@section('content')
<div class="space-y-6 max-w-4xl">
    <a href="{{ route('musician.transactions.index') }}" class="inline-flex items-center gap-1.5 text-xs text-svara-muted hover:text-white transition">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Kembali ke Daftar Transaksi</span>
    </a>

    <div class="bg-dark-card border border-dark-border rounded-3xl p-8 shadow-xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-dark-border pb-6">
            <div>
                <span class="text-xs uppercase font-bold text-svara-cyan tracking-wider">Nomor Registrasi Transaksi</span>
                <h1 class="text-2xl font-mono font-extrabold text-white mt-0.5">{{ $transaction->transaction_number }}</h1>
            </div>
            <div>
                @if($transaction->status == 'approved')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">Disetujui</span>
                @elseif($transaction->status == 'submitted')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30">Diajukan</span>
                @elseif($transaction->status == 'revision_required')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-500/15 text-indigo-400 border border-indigo-500/30">Perlu Revisi</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-500/15 text-rose-400 border border-rose-500/30">Ditolak</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs">
            <div>
                <span class="text-svara-muted block mb-1">Judul Lagu</span>
                <span class="font-bold text-white text-sm">{{ $transaction->song->title ?? 'N/A' }}</span>
            </div>
            <div>
                <span class="text-svara-muted block mb-1">Jenis Pengajuan</span>
                <span class="font-bold text-white text-sm">{{ ucwords(str_replace('_', ' ', $transaction->submission_type)) }}</span>
            </div>
            <div>
                <span class="text-svara-muted block mb-1">Tanggal Diajukan</span>
                <span class="text-white">{{ $transaction->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
            </div>
            <div>
                <span class="text-svara-muted block mb-1">Waktu Review Terakhir</span>
                <span class="text-white">{{ $transaction->reviewed_at ? $transaction->reviewed_at->translatedFormat('d F Y, H:i') . ' WIB' : 'Belum selesai ditinjau' }}</span>
            </div>
        </div>

        @if($transaction->admin_notes)
            <div class="bg-dark-base/70 border border-dark-border p-4 rounded-xl space-y-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-svara-muted">Catatan Admin / Keputusan Kurasi:</span>
                <p class="text-xs text-white leading-relaxed font-mono">
                    "{{ $transaction->admin_notes }}"
                </p>
            </div>
        @endif

        @if($transaction->certificate_number)
            <div class="pt-4 border-t border-dark-border flex items-center justify-between">
                <div>
                    <span class="text-xs text-emerald-400 font-bold block">Tersedia Bukti Persetujuan Publikasi (PDF)</span>
                    <span class="text-[11px] text-svara-muted">Nomor Dokumen: {{ $transaction->certificate_number }}</span>
                </div>
                <a href="{{ route('musician.certificates.download', $transaction->license_id) }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-lg">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    <span>Unduh PDF</span>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
