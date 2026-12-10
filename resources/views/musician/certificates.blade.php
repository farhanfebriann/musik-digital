@extends('layouts.musician')

@section('title', 'Bukti Persetujuan Publikasi — SVARA')
@section('page_title', 'Daftar Bukti Persetujuan Publikasi')

@section('content')
<div class="space-y-6 max-w-5xl">
    <div>
        <h1 class="text-xl font-bold text-white">Bukti Persetujuan Publikasi</h1>
        <p class="text-xs text-svara-muted mt-1">Dokumen PDF resmi bukti persetujuan kurasi internal platform SVARA atas karya yang disetujui</p>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-dark-base/80 border-b border-dark-border text-svara-muted uppercase text-[10px] tracking-wider font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Nomor Dokumen</th>
                        <th class="py-3.5 px-4">Judul Lagu</th>
                        <th class="py-3.5 px-4">Diterbitkan Oleh</th>
                        <th class="py-3.5 px-4">Tanggal Diterbitkan</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                    @forelse($certificates as $cert)
                    <tr class="hover:bg-dark-hover/50 transition">
                        <td class="py-3.5 px-4 font-mono font-bold text-svara-purple">
                            {{ $cert->certificate_number }}
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-white">
                            {{ $cert->song->title ?? 'Lagu' }}
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted">
                            {{ $cert->issuer->name ?? 'Kurator Platform' }}
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted text-[11px]">
                            {{ $cert->issued_at ? $cert->issued_at->format('d M Y, H:i') : '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('musician.certificates.download', $cert->id) }}" class="inline-flex items-center gap-1.5 bg-emerald-600/20 hover:bg-emerald-600/30 border border-emerald-500/30 text-emerald-400 text-xs font-semibold px-3 py-1.5 rounded-xl transition">
                                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                <span>Unduh PDF</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-xs text-svara-muted">
                            Belum ada sertifikat publikasi yang diterbitkan. Sertifikat akan otomatis diterbitkan saat karya Anda disetujui kurator.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($certificates->hasPages())
        <div class="p-4 border-t border-dark-border">
            {{ $certificates->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
