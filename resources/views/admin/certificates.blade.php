@extends('layouts.admin')

@section('title', 'Manajemen Bukti Publikasi — SVARA Admin')
@section('page_title', 'Semua Bukti Persetujuan Publikasi (PDF)')

@section('content')
<div class="space-y-6 max-w-6xl">
    <div>
        <h1 class="text-xl font-bold text-white">Katalog Bukti Persetujuan Publikasi</h1>
        <p class="text-xs text-svara-muted mt-1">Daftar seluruh sertifikat bukti kelayakan dan lisensi publikasi platform yang diterbitkan</p>
    </div>

    <div class="bg-dark-card border border-dark-border rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-dark-base/80 border-b border-dark-border text-svara-muted uppercase text-[10px] tracking-wider font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">Nomor Dokumen</th>
                        <th class="py-3.5 px-4">Judul Lagu</th>
                        <th class="py-3.5 px-4">Musisi</th>
                        <th class="py-3.5 px-4">Kurator Penerbit</th>
                        <th class="py-3.5 px-4">Tanggal Terbit</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-border">
                    @forelse($certs as $c)
                    <tr class="hover:bg-dark-hover/50 transition">
                        <td class="py-3.5 px-4 font-mono font-bold text-amber-400">
                            {{ $c->certificate_number }}
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-white">
                            {{ $c->song->title ?? 'Lagu' }}
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted">
                            {{ $c->musisi->name ?? '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-svara-cyan">
                            {{ $c->issuer->name ?? 'Admin Svara' }}
                        </td>
                        <td class="py-3.5 px-4 text-svara-muted text-[11px]">
                            {{ $c->issued_at ? $c->issued_at->format('d M Y, H:i') : '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('admin.certificates.download', $c->id) }}" class="inline-flex items-center gap-1.5 bg-emerald-600/20 hover:bg-emerald-600/30 border border-emerald-500/30 text-emerald-400 text-xs font-semibold px-3 py-1.5 rounded-xl transition">
                                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                <span>Unduh PDF</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-xs text-svara-muted">
                            Belum ada sertifikat publikasi yang diterbitkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($certs->hasPages())
        <div class="p-4 border-t border-dark-border">
            {{ $certs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
