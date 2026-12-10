@extends('layouts.musician')

@section('title', 'Detail Pengajuan â€” ' . $song->title)
@section('page_title', 'Status Pengajuan: ' . $song->title)

@section('content')
<div class="space-y-8 max-w-5xl">

    <!-- Header Status Overview -->
    <div class="bg-dark-card border border-dark-border rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row items-center md:items-start gap-6 shadow-xl">
        <img src="{{ $song->cover_url }}" alt="{{ $song->title }}" class="w-32 h-32 rounded-2xl object-cover shadow-lg border border-dark-border flex-shrink-0">
        
        <div class="flex-1 text-center md:text-left space-y-3">
            <div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
                <span class="px-2.5 py-0.5 rounded-md bg-dark-base text-svara-cyan font-semibold text-xs">
                    {{ $song->genre }}
                </span>
                @if($song->status == 'published')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 flex items-center gap-1">
                        <i data-lucide="check" class="w-3 h-3"></i> Disetujui & Terbit Publik
                    </span>
                @elseif(in_array($song->status, ['pending_review', 'under_review']))
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30 flex items-center gap-1">
                        <i data-lucide="clock" class="w-3 h-3"></i> Menunggu Kurasi Admin
                    </span>
                @elseif($song->status == 'revision_required')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-500/15 text-indigo-400 border border-indigo-500/30 flex items-center gap-1">
                        <i data-lucide="alert-triangle" class="w-3 h-3"></i> Perlu Revisi Musisi
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-500/15 text-rose-400 border border-rose-500/30 flex items-center gap-1">
                        <i data-lucide="x" class="w-3 h-3"></i> Ditolak oleh Admin
                    </span>
                @endif
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">{{ $song->title }}</h1>
            <p class="text-xs text-svara-muted">
                Diajukan pada {{ $song->created_at->translatedFormat('d F Y, H:i') }} WIB &bull; Artis: {{ $song->artist_name }}
            </p>

            <div class="pt-2 flex flex-wrap items-center justify-center md:justify-start gap-3">
                @if($song->audio_url)
                    <button onclick="playLocalPreview('{{ $song->audio_url }}', this)" class="inline-flex items-center gap-2 bg-svara-purple hover:bg-svara-purpleDark text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-md">
                        <i data-lucide="play" class="w-4 h-4 fill-white"></i>
                        <span id="preview-btn-text">Dengarkan Audio</span>
                    </button>
                @endif

                @if($song->status == 'published')
                    <a href="{{ route('songs.show', $song->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 bg-dark-base hover:bg-dark-hover border border-dark-border text-white text-xs font-semibold px-4 py-2 rounded-xl transition">
                        <i data-lucide="external-link" class="w-3.5 h-3.5 text-svara-cyan"></i>
                        <span>Lihat di Halaman Publik</span>
                    </a>

                    @if($song->certificate)
                        <a href="{{ route('musician.certificates.download', $song->certificate->id) }}" class="inline-flex items-center gap-1.5 bg-emerald-600/20 hover:bg-emerald-600/30 border border-emerald-500/30 text-emerald-300 text-xs font-semibold px-4 py-2 rounded-xl transition">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                            <span>Unduh Bukti Persetujuan (PDF)</span>
                        </a>
                    @endif
                @endif
            </div>
        </div>
    </div>

    <!-- Rejection / Revision Alert with Reason -->
    @if(in_array($song->status, ['rejected', 'revision_required']))
        <div class="bg-rose-950/30 border border-rose-500/40 rounded-2xl p-6 space-y-3">
            <div class="flex items-center gap-2 text-rose-400 font-bold text-sm">
                <i data-lucide="alert-octagon" class="w-5 h-5"></i>
                <span>Catatan Keputusan Kurasi Admin:</span>
            </div>
            @php
                $latestReview = $song->reviews->last();
            @endphp
            <div class="bg-dark-base/80 p-4 rounded-xl border border-rose-500/20 text-xs text-rose-200 leading-relaxed font-mono">
                "{{ $latestReview->notes ?? 'Data belum memenuhi ketentuan platform.' }}"
            </div>
            <p class="text-xs text-svara-muted">
                Anda dapat memperbarui file audio, cover, atau metadata di bawah ini dan mengajukan ulang karya untuk ditinjau kembali.
            </p>
        </div>

        <!-- Resubmission Form -->
        <div class="bg-dark-card border border-dark-border rounded-2xl p-6 space-y-4">
            <h3 class="font-bold text-white text-sm">Form Perbaikan & Pengajuan Ulang</h3>
            <form action="{{ route('musician.songs.resubmit', $song->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-svara-muted mb-1">Unggah Audio Baru (Jika diperlukan perbaikan)</label>
                        <input type="file" name="audio_file" accept=".mp3,.wav,.flac" class="w-full text-xs text-svara-muted file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-dark-base file:text-white hover:file:bg-dark-hover">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-svara-muted mb-1">Unggah Cover Baru (Jika diperlukan)</label>
                        <input type="file" name="cover_file" accept="image/*" class="w-full text-xs text-svara-muted file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-dark-base file:text-white hover:file:bg-dark-hover">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-svara-muted mb-1">Pembaruan Deskripsi / Klarifikasi Hak Cipta</label>
                    <textarea name="copyright_info" rows="2" class="w-full bg-dark-base text-white text-xs p-3 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple">{{ old('copyright_info', $song->copyright_info) }}</textarea>
                </div>

                <button type="submit" class="bg-gradient-to-r from-svara-purple to-svara-cyan hover:opacity-95 text-white text-xs font-bold px-6 py-2.5 rounded-xl transition shadow-lg">
                    Kirim Ulang untuk Kurasi
                </button>
            </form>
        </div>
    @endif

    <!-- Review Timeline History -->
    <div class="bg-dark-card border border-dark-border rounded-2xl p-6 space-y-4">
        <h3 class="font-bold text-white text-sm flex items-center gap-2">
            <i data-lucide="history" class="w-4 h-4 text-svara-purple"></i>
            <span>Riwayat Kurasi & Catatan Admin</span>
        </h3>

        <div class="space-y-3 pt-2">
            @forelse($song->reviews as $rev)
                <div class="bg-dark-base/50 border border-dark-border/60 rounded-xl p-4 space-y-1">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-white flex items-center gap-1.5">
                            <i data-lucide="shield" class="w-3.5 h-3.5 text-amber-400"></i>
                            {{ $rev->admin->name ?? 'Admin Kurator' }}
                        </span>
                        <span class="text-[11px] text-svara-muted">
                            {{ $rev->decision_at ? $rev->decision_at->format('d M Y, H:i') : $rev->created_at->format('d M Y, H:i') }}
                        </span>
                    </div>
                    <div class="text-[11px] font-semibold uppercase tracking-wider {{ $rev->status == 'approved' ? 'text-emerald-400' : ($rev->status == 'revision_required' ? 'text-indigo-400' : 'text-rose-400') }}">
                        Keputusan: {{ $rev->status == 'approved' ? 'Disetujui' : ($rev->status == 'revision_required' ? 'Diminta Revisi' : 'Ditolak') }}
                    </div>
                    <p class="text-xs text-svara-muted pt-1">
                        "{{ $rev->notes ?? 'Tidak ada catatan tambahan.' }}"
                    </p>
                </div>
            @empty
                <div class="text-xs text-svara-muted py-4 text-center">
                    Lagu sedang berada dalam antrean kurasi. Belum ada catatan keputusan dari admin.
                </div>
            @endforelse
        </div>
    </div>

</div>

@push('scripts')
<script>
    let isPlaying = false;
    const previewAudio = document.getElementById('svara-preview-audio');

    function playLocalPreview(url, btn) {
        if (!isPlaying) {
            previewAudio.src = url;
            previewAudio.play();
            isPlaying = true;
            document.getElementById('preview-btn-text').textContent = 'Jeda Audio';
        } else {
            previewAudio.pause();
            isPlaying = false;
            document.getElementById('preview-btn-text').textContent = 'Dengarkan Audio';
        }
    }

    previewAudio.addEventListener('ended', () => {
        isPlaying = false;
        document.getElementById('preview-btn-text').textContent = 'Dengarkan Audio';
    });
</script>
@endpush
@endsection

