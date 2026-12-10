@extends('layouts.admin')

@section('title', 'Kurasi Lagu ??? ' . $song->title)
@section('page_title', 'Pemeriksaan & Kurasi: ' . $song->title)

@section('content')
<div class="space-y-8 max-w-5xl">
    <a href="{{ route('admin.songs.queue') }}" class="inline-flex items-center gap-1.5 text-xs text-svara-muted hover:text-white transition">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Kembali ke Antrean Kurasi</span>
    </a>

    <!-- Top Card: Song Metadata & Player -->
    <div class="bg-dark-card border border-dark-border rounded-3xl p-6 sm:p-8 flex flex-col md:flex-row items-center md:items-start gap-8 shadow-2xl">
        <img src="{{ $song->cover_url }}" alt="{{ $song->title }}" class="w-44 h-44 rounded-2xl object-cover shadow-xl border border-dark-border flex-shrink-0">

        <div class="flex-1 text-center md:text-left space-y-4">
            <div class="flex flex-wrap items-center justify-center md:justify-start gap-2">
                <span class="px-2.5 py-0.5 rounded-md bg-dark-base text-svara-cyan font-semibold text-xs">
                    {{ $song->genre }}
                </span>
                @if($song->status == 'published')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">Published</span>
                @elseif(in_array($song->status, ['pending_review', 'under_review']))
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30 animate-pulse">Menunggu Kurasi</span>
                @elseif($song->status == 'revision_required')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-500/15 text-indigo-400 border border-indigo-500/30">Menunggu Revisi Musisi</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-500/15 text-rose-400 border border-rose-500/30">Ditolak</span>
                @endif
            </div>

            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white">{{ $song->title }}</h1>
                <p class="text-xs text-svara-muted mt-1">
                    Diajukan oleh: <strong class="text-white">{{ $song->artist_name }}</strong> ({{ $song->musician->email ?? '-' }}) &bull; {{ $song->created_at->translatedFormat('d F Y, H:i') }} WIB
                </p>
            </div>

            <!-- Built-in Dedicated Curation Audio Player -->
            @if($song->audio_url)
            <div class="bg-dark-base/80 border border-dark-border p-4 rounded-2xl space-y-2">
                <div class="flex items-center justify-between text-xs font-semibold text-white">
                    <span class="flex items-center gap-1.5 text-svara-cyan">
                        <i data-lucide="volume-2" class="w-4 h-4"></i>
                        <span>Pemutar Audio Pemeriksaan Kurasi</span>
                    </span>
                    <span id="curation-time" class="font-mono text-[11px] text-svara-muted">0:00 / 0:00</span>
                </div>
                <div class="flex items-center gap-3">
                    <button id="curation-play-btn" onclick="toggleCurationAudio()" class="w-10 h-10 rounded-xl bg-amber-500 hover:bg-amber-400 text-dark-base flex items-center justify-center font-bold transition shadow-md flex-shrink-0">
                        <i id="curation-icon" data-lucide="play" class="w-5 h-5 ml-0.5 fill-current"></i>
                    </button>
                    <input id="curation-seek" type="range" min="0" max="100" value="0" class="flex-1 h-1.5 bg-dark-card rounded-lg appearance-none cursor-pointer accent-amber-500">
                </div>
                <audio id="curation-audio" src="{{ $song->audio_url }}" preload="metadata"></audio>
            </div>
            @endif
        </div>
    </div>

    <!-- Metadata & Ownership Inspection -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
        <!-- Metadata -->
        <div class="bg-dark-card border border-dark-border rounded-2xl p-6 space-y-4">
            <h3 class="font-bold text-white text-sm uppercase tracking-wider text-svara-cyan">Pemeriksaan Metadata</h3>
            <div class="space-y-3">
                <div class="flex justify-between border-b border-dark-border/60 pb-2">
                    <span class="text-svara-muted">Judul Karya</span>
                    <span class="text-white font-medium">{{ $song->title }}</span>
                </div>
                <div class="flex justify-between border-b border-dark-border/60 pb-2">
                    <span class="text-svara-muted">Genre Musik</span>
                    <span class="text-white font-medium">{{ $song->genre }}</span>
                </div>
                <div class="flex justify-between border-b border-dark-border/60 pb-2">
                    <span class="text-svara-muted">Nama Artis / Penampil</span>
                    <span class="text-white font-medium">{{ $song->artist_name }}</span>
                </div>
                <div class="flex justify-between border-b border-dark-border/60 pb-2">
                    <span class="text-svara-muted">Lisensi Diajukan</span>
                    <span class="text-white font-medium">{{ $song->license_type ?? 'Lisensi Standar' }}</span>
                </div>
                <div class="pt-1">
                    <span class="text-svara-muted block mb-1">Deskripsi Karya:</span>
                    <p class="text-white bg-dark-base/50 p-2.5 rounded-xl border border-dark-border leading-relaxed">
                        {{ $song->description ?? 'Tidak ada deskripsi.' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Ownership & Legal Declaration -->
        <div class="bg-dark-card border border-dark-border rounded-2xl p-6 space-y-4">
            <h3 class="font-bold text-white text-sm uppercase tracking-wider text-amber-400">Pernyataan Hak & Orisinalitas</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between border-b border-dark-border/60 pb-2">
                    <span class="text-svara-muted">Deklarasi Kepemilikan</span>
                    <span class="font-bold text-emerald-400 flex items-center gap-1">
                        <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Telah Disetujui
                    </span>
                </div>
                <div class="flex items-center justify-between border-b border-dark-border/60 pb-2">
                    <span class="text-svara-muted">Persetujuan Ketentuan</span>
                    <span class="font-bold text-emerald-400 flex items-center gap-1">
                        <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Telah Disetujui
                    </span>
                </div>
                <div>
                    <span class="text-svara-muted block mb-1">Pernyataan Hak Cipta Pencipta:</span>
                    <p class="text-white bg-dark-base/50 p-2.5 rounded-xl border border-dark-border leading-relaxed font-mono">
                        "{{ $song->copyright_info ?? 'Karya original pencipta' }}"
                    </p>
                </div>
                <div class="bg-amber-500/10 border border-amber-500/20 p-3 rounded-xl text-[11px] text-amber-300">
                    <strong>Pedoman Kurator:</strong> Pastikan kualitas audio jernih, tidak terindikasi pembajakan karya orang lain, dan metadata sesuai standar etika platform.
                </div>
            </div>
        </div>
    </div>

    <!-- ?????? Curation Decision Workbench ??????????????????????????????????????????????????????????????????????????????????????????????????? -->
    <div class="bg-dark-card border border-dark-border rounded-3xl p-6 sm:p-8 space-y-6">
        <div>
            <h2 class="text-lg font-bold text-white">Keputusan Kurasi Admin</h2>
            <p class="text-xs text-svara-muted mt-0.5">Tentukan persetujuan karya untuk disiarkan ke publik atau berikan alasan revisi/penolakan yang jelas</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- 1. Form Setujui (Approve) -->
            <div class="bg-emerald-950/20 border border-emerald-500/30 rounded-2xl p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 text-emerald-400 font-bold text-sm mb-2">
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                        <span>Setujui Karya</span>
                    </div>
                    <p class="text-[11px] text-svara-muted mb-4">
                        Karya akan langsung berstatus <strong>published</strong>, tersedia di halaman publik, dan sistem akan menerbitkan sertifikat persetujuan PDF resmi.
                    </p>
                </div>
                <form action="{{ route('admin.songs.approve', $song->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <input type="text" name="notes" placeholder="Catatan persetujuan (opsional)" class="w-full bg-dark-base text-white text-xs p-2.5 rounded-xl border border-dark-border">
                    <button type="submit" onclick="return confirm('Apakah Anda yakin menyetujui dan mempublikasikan karya ini?')" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs py-2.5 rounded-xl transition shadow">
                        Setujui & Publikasikan
                    </button>
                </form>
            </div>

            <!-- 2. Form Minta Revisi (Revision Required) -->
            <div class="bg-indigo-950/20 border border-indigo-500/30 rounded-2xl p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 text-indigo-400 font-bold text-sm mb-2">
                        <i data-lucide="edit-3" class="w-5 h-5"></i>
                        <span>Minta Revisi Musisi</span>
                    </div>
                    <p class="text-[11px] text-svara-muted mb-4">
                        Musisi akan menerima catatan perbaikan dan dapat mengunggah ulang file audio atau cover yang diperbaiki.
                    </p>
                </div>
                <form action="{{ route('admin.songs.revision', $song->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <textarea name="notes" rows="2" required placeholder="Tuliskan bagian yang wajib diperbaiki musisi..." class="w-full bg-dark-base text-white text-xs p-2.5 rounded-xl border border-dark-border"></textarea>
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs py-2.5 rounded-xl transition shadow">
                        Kirim Permintaan Revisi
                    </button>
                </form>
            </div>

            <!-- 3. Form Tolak (Reject) -->
            <div class="bg-rose-950/20 border border-rose-500/30 rounded-2xl p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 text-rose-400 font-bold text-sm mb-2">
                        <i data-lucide="x-circle" class="w-5 h-5"></i>
                        <span>Tolak Pengajuan</span>
                    </div>
                    <p class="text-[11px] text-svara-muted mb-4">
                        Karya tidak akan dipublikasikan. Alasan penolakan wajib dicantumkan secara transparan untuk musisi.
                    </p>
                </div>
                <form action="{{ route('admin.songs.reject', $song->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <textarea name="notes" rows="2" required placeholder="Tuliskan alasan penolakan secara spesifik..." class="w-full bg-dark-base text-white text-xs p-2.5 rounded-xl border border-dark-border"></textarea>
                    <button type="submit" onclick="return confirm('Apakah Anda yakin menolak pengajuan karya ini?')" class="w-full bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs py-2.5 rounded-xl transition shadow">
                        Tolak Pengajuan
                    </button>
                </form>
            </div>

        </div>
    </div>

    <!-- Review Audit History -->
    <div class="bg-dark-card border border-dark-border rounded-2xl p-6 space-y-4">
        <h3 class="font-bold text-white text-sm flex items-center gap-2">
            <i data-lucide="history" class="w-4 h-4 text-amber-400"></i>
            <span>Histori Keputusan Kurasi Lagu Ini</span>
        </h3>

        <div class="space-y-3 pt-1">
            @forelse($song->reviews as $rev)
                <div class="bg-dark-base/50 border border-dark-border p-3.5 rounded-xl flex items-start justify-between gap-3 text-xs">
                    <div>
                        <div class="font-bold text-white">Kurator: {{ $rev->admin->name ?? 'Admin' }}</div>
                        <p class="text-svara-muted mt-1">"{{ $rev->notes }}"</p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        @if($rev->status == 'approved')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">Disetujui</span>
                        @elseif($rev->status == 'revision_required')
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-500/15 text-indigo-400 border border-indigo-500/30">Minta Revisi</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/15 text-rose-400 border border-rose-500/30">Ditolak</span>
                        @endif
                        <div class="text-[10px] text-svara-muted mt-1">{{ $rev->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            @empty
                <div class="text-xs text-svara-muted py-3 text-center">
                    Belum ada riwayat review sebelumnya.
                </div>
            @endforelse
        </div>
    </div>

</div>

@push('scripts')
<script>
    const curationAudio = document.getElementById('curation-audio');
    const curationSeek = document.getElementById('curation-seek');
    const curationTime = document.getElementById('curation-time');
    const curationIcon = document.getElementById('curation-icon');
    let isCurationPlaying = false;

    function formatTime(s) {
        if (isNaN(s)) return "0:00";
        const m = Math.floor(s / 60);
        const sec = Math.floor(s % 60);
        return `${m}:${sec < 10 ? '0' : ''}${sec}`;
    }

    if (curationAudio) {
        curationAudio.addEventListener('loadedmetadata', () => {
            curationTime.textContent = `0:00 / ${formatTime(curationAudio.duration)}`;
        });

        curationAudio.addEventListener('timeupdate', () => {
            if (curationAudio.duration) {
                curationSeek.value = (curationAudio.currentTime / curationAudio.duration) * 100;
                curationTime.textContent = `${formatTime(curationAudio.currentTime)} / ${formatTime(curationAudio.duration)}`;
            }
        });

        curationSeek.addEventListener('input', () => {
            if (curationAudio.duration) {
                curationAudio.currentTime = (curationSeek.value / 100) * curationAudio.duration;
            }
        });

        curationAudio.addEventListener('ended', () => {
            isCurationPlaying = false;
            curationIcon.setAttribute('data-lucide', 'play');
            lucide.createIcons();
        });
    }

    function toggleCurationAudio() {
        if (!curationAudio) return;
        if (!isCurationPlaying) {
            curationAudio.play();
            isCurationPlaying = true;
            curationIcon.setAttribute('data-lucide', 'pause');
        } else {
            curationAudio.pause();
            isCurationPlaying = false;
            curationIcon.setAttribute('data-lucide', 'play');
        }
        lucide.createIcons();
    }
</script>
@endpush
@endsection

