@extends('layouts.musician')

@section('title', 'Ajukan Lagu Baru — SVARA Studio')
@section('page_title', 'Pengajuan Karya Musik Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Header Description Card -->
    <div class="bg-gradient-to-r from-purple-950/60 via-dark-card to-dark-base border border-svara-purple/30 rounded-3xl p-6 sm:p-8 shadow-xl relative overflow-hidden">
        <div class="absolute -right-12 -top-12 w-48 h-48 bg-svara-purple/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10">
            <span class="text-xs uppercase font-bold text-svara-cyan tracking-wider">Distribusi Resmi Platform</span>
            <h1 class="text-2xl font-extrabold text-white mt-1">Formulir Pengajuan Lagu & Lisensi Publikasi</h1>
            <p class="text-xs text-svara-muted mt-2 leading-relaxed max-w-xl">
                Unggah karya musik terbaik Anda. Tim kurator SVARA akan meninjau kelayakan audio, orisinalitas, dan bukti kepemilikan sebelum karya diterbitkan secara publik.
            </p>
        </div>
    </div>

    <!-- Multi-step Form Card -->
    <div class="bg-dark-card border border-dark-border rounded-3xl p-6 sm:p-8 shadow-2xl relative">

        <!-- Stepper Navigation Header -->
        <div class="mb-8">
            <div class="grid grid-cols-3 gap-2 sm:gap-4 mb-4">
                <!-- Step 1 Indicator -->
                <div id="step-tab-1" class="step-tab flex items-center gap-2.5 p-2 sm:p-3 rounded-2xl bg-svara-purple/20 border border-svara-purple/40 text-white transition-all">
                    <div id="step-num-1" class="w-7 h-7 rounded-xl bg-svara-purple text-white font-bold text-xs flex items-center justify-center flex-shrink-0">
                        1
                    </div>
                    <div class="overflow-hidden hidden sm:block">
                        <div class="text-[10px] text-svara-cyan font-bold uppercase tracking-wider">Langkah 1</div>
                        <div class="text-xs font-semibold truncate">Berkas Karya</div>
                    </div>
                </div>

                <!-- Step 2 Indicator -->
                <div id="step-tab-2" class="step-tab flex items-center gap-2.5 p-2 sm:p-3 rounded-2xl bg-dark-base border border-dark-border text-svara-muted transition-all">
                    <div id="step-num-2" class="w-7 h-7 rounded-xl bg-dark-card text-svara-muted font-bold text-xs flex items-center justify-center flex-shrink-0">
                        2
                    </div>
                    <div class="overflow-hidden hidden sm:block">
                        <div class="text-[10px] uppercase font-bold tracking-wider">Langkah 2</div>
                        <div class="text-xs font-semibold truncate">Metadata Lagu</div>
                    </div>
                </div>

                <!-- Step 3 Indicator -->
                <div id="step-tab-3" class="step-tab flex items-center gap-2.5 p-2 sm:p-3 rounded-2xl bg-dark-base border border-dark-border text-svara-muted transition-all">
                    <div id="step-num-3" class="w-7 h-7 rounded-xl bg-dark-card text-svara-muted font-bold text-xs flex items-center justify-center flex-shrink-0">
                        3
                    </div>
                    <div class="overflow-hidden hidden sm:block">
                        <div class="text-[10px] uppercase font-bold tracking-wider">Langkah 3</div>
                        <div class="text-xs font-semibold truncate">Lisensi & Legalitas</div>
                    </div>
                </div>
            </div>

            <!-- Progress bar line -->
            <div class="w-full bg-dark-base h-1.5 rounded-full overflow-hidden">
                <div id="step-progress-bar" class="bg-gradient-to-r from-svara-purple to-svara-cyan h-full transition-all duration-300" style="width: 33%"></div>
            </div>
        </div>

        <!-- Inline Validation Warning Box -->
        <div id="inline-validation-alert" class="hidden mb-6 bg-rose-950/60 border border-rose-500/50 p-4 rounded-2xl text-xs text-rose-300 flex items-start gap-3 shadow-lg">
            <i data-lucide="alert-circle" class="w-5 h-5 text-rose-400 flex-shrink-0 mt-0.5"></i>
            <div id="inline-validation-message" class="font-medium"></div>
        </div>

        <form id="song-upload-form" action="{{ route('musician.songs.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- ── STEP 1: Audio & Cover Files ──────────────────────────────── -->
            <div id="step-1" class="step-panel space-y-6">
                <!-- Audio File Dropzone -->
                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-2">
                        Berkas Audio Lagu <span class="text-rose-400">*</span>
                    </label>
                    <div id="audio-dropzone" class="border-2 border-dashed border-dark-border hover:border-svara-purple rounded-3xl p-8 text-center transition-all bg-dark-base/40 relative cursor-pointer group" onclick="document.getElementById('audio-input').click()">
                        <div class="w-16 h-16 rounded-2xl bg-svara-purple/15 text-svara-purple flex items-center justify-center mx-auto mb-3 group-hover:scale-105 transition-transform">
                            <i data-lucide="upload-cloud" class="w-8 h-8"></i>
                        </div>
                        <h4 class="text-sm font-bold text-white mb-1">Pilih atau Seret Berkas Audio ke Sini</h4>
                        <p class="text-xs text-svara-muted mb-4">Format didukung: MP3, WAV, FLAC, OGG, AAC (Maks. 50MB)</p>
                        <span class="inline-flex items-center gap-2 bg-dark-card group-hover:bg-svara-purple group-hover:text-white border border-dark-border text-svara-muted text-xs font-semibold px-5 py-2.5 rounded-xl transition">
                            <i data-lucide="folder-search" class="w-4 h-4"></i>
                            <span>Telusuri Berkas Audio</span>
                        </span>
                        <input type="file" name="audio_file" id="audio-input" accept=".mp3,.wav,.flac,.ogg,.aac" required class="hidden" onchange="handleAudioSelect(this)">
                    </div>

                    <!-- Audio Selected Details Card -->
                    <div id="audio-selected-info" class="hidden mt-3 bg-dark-base border border-svara-purple/40 p-3.5 rounded-2xl flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <div class="w-10 h-10 rounded-xl bg-svara-purple/20 text-svara-purple flex items-center justify-center flex-shrink-0">
                                <i data-lucide="music-2" class="w-5 h-5"></i>
                            </div>
                            <div class="overflow-hidden">
                                <div id="audio-filename" class="text-xs font-bold text-white truncate"></div>
                                <div id="audio-filesize" class="text-[11px] text-svara-cyan"></div>
                            </div>
                        </div>
                        <button type="button" onclick="document.getElementById('audio-input').click()" class="text-xs text-svara-muted hover:text-white underline flex-shrink-0">
                            Ganti File
                        </button>
                    </div>
                </div>

                <!-- Cover Artwork Dropzone with Live Image Preview -->
                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-2">
                        Cover Seni / Artwork Lagu <span class="text-rose-400">*</span>
                    </label>

                    <div id="cover-dropzone" class="border-2 border-dashed border-dark-border hover:border-svara-cyan rounded-3xl p-6 text-center transition-all bg-dark-base/40 relative cursor-pointer group" onclick="document.getElementById('cover-input').click()">
                        <!-- Empty Dropzone State -->
                        <div id="cover-empty-state">
                            <div class="w-14 h-14 rounded-2xl bg-svara-cyan/15 text-svara-cyan flex items-center justify-center mx-auto mb-3 group-hover:scale-105 transition-transform">
                                <i data-lucide="image" class="w-7 h-7"></i>
                            </div>
                            <h4 class="text-xs font-bold text-white mb-1">Unggah Cover Seni Album / Single</h4>
                            <p class="text-[11px] text-svara-muted mb-3">Format: JPG, PNG, WEBP &bull; Rasio 1:1 Persegi (Maks. 5MB)</p>
                            <span class="inline-flex items-center gap-2 bg-dark-card group-hover:bg-svara-cyan group-hover:text-dark-base border border-dark-border text-svara-muted text-xs font-semibold px-4 py-2 rounded-xl transition">
                                <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                                <span>Pilih Gambar Cover</span>
                            </span>
                        </div>

                        <!-- Live Preview State -->
                        <div id="cover-preview-state" class="hidden flex items-center justify-center gap-6">
                            <img id="cover-preview-img" src="" alt="Cover Preview" class="w-28 h-28 rounded-2xl object-cover border-2 border-svara-cyan shadow-xl">
                            <div class="text-left space-y-1">
                                <div class="text-xs font-bold text-white">Cover Berhasil Dipilih</div>
                                <div id="cover-filename" class="text-[11px] text-svara-muted truncate max-w-xs"></div>
                                <div class="text-[10px] text-emerald-400 font-semibold flex items-center gap-1">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i> Siap diunggah
                                </div>
                                <button type="button" class="mt-2 text-xs text-svara-cyan hover:underline block font-semibold">
                                    Ganti Cover
                                </button>
                            </div>
                        </div>

                        <input type="file" name="cover_file" id="cover-input" accept="image/*" required class="hidden" onchange="handleCoverSelect(this)">
                    </div>
                </div>
            </div>

            <!-- ── STEP 2: Song Metadata ───────────────────────────────────── -->
            <div id="step-2" class="step-panel space-y-5 hidden">
                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Judul Lagu <span class="text-rose-400">*</span></label>
                    <input type="text" name="title" id="song-title" required value="{{ old('title') }}" placeholder="Contoh: Senja di Pelataran"
                           class="w-full bg-dark-base text-white text-sm px-4 py-3 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Genre Musik <span class="text-rose-400">*</span></label>
                        <select name="genre" id="song-genre" required class="w-full bg-dark-base text-white text-sm px-4 py-3 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple transition cursor-pointer">
                            <option value="">Pilih Genre</option>
                            @foreach($genres as $g)
                                <option value="{{ $g }}" {{ old('genre') == $g ? 'selected' : '' }}>{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Nama Artis / Penampil <span class="text-rose-400">*</span></label>
                        <input type="text" name="artist_name" id="song-artist" required value="{{ old('artist_name', auth()->user()->name) }}"
                               class="w-full bg-dark-base text-white text-sm px-4 py-3 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Deskripsi & Cerita di Balik Lagu (Opsional)</label>
                    <textarea name="description" rows="3" placeholder="Ceritakan inspirasi, makna lirik, atau musisi pengiring yang terlibat dalam proses penciptaan karya..."
                              class="w-full bg-dark-base text-white text-xs p-3.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple transition">{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- ── STEP 3: Legal, Ownership & Terms ────────────────────────── -->
            <div id="step-3" class="step-panel space-y-5 hidden">
                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Skema Lisensi Distribusi <span class="text-rose-400">*</span></label>
                    <select name="license_type" required class="w-full bg-dark-base text-white text-sm px-4 py-3 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple transition cursor-pointer">
                        <option value="Lisensi Publikasi Digital SVARA">Lisensi Publikasi Digital SVARA (Standar Non-Eksklusif)</option>
                        <option value="Creative Commons (CC-BY)">Creative Commons Attribution (CC-BY)</option>
                        <option value="Creative Commons (CC-BY-NC)">Creative Commons Non-Komersial (CC-BY-NC)</option>
                    </select>
                    <p class="text-[11px] text-svara-muted mt-1.5">
                        Hak cipta master dan komposisi tetap 100% milik musisi. Lisensi hanya memberikan hak penyiaran non-eksklusif di platform SVARA.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Deklarasi Hak Cipta & Pencipta <span class="text-rose-400">*</span></label>
                    <textarea name="copyright_info" rows="2" required placeholder="Contoh: Diciptakan oleh {{ auth()->user()->name }}, rekaman dan komposisi original tanpa sampel tidak berizin."
                              class="w-full bg-dark-base text-white text-xs p-3.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple transition">{{ old('copyright_info', 'Karya original diciptakan oleh ' . auth()->user()->name . '. Hak cipta dilindungi undang-undang.') }}</textarea>
                </div>

                <!-- Declarations Checkboxes -->
                <div class="bg-dark-base/80 border border-dark-border p-5 rounded-2xl space-y-3.5">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="ownership_declaration" id="ownership-check" value="1" required class="mt-1 rounded bg-dark-base border-dark-border text-svara-purple focus:ring-0">
                        <span class="text-xs text-svara-muted leading-relaxed">
                            <strong class="text-white">Pernyataan Hak & Orisinalitas:</strong> Saya menyatakan dengan sebenar-benarnya bahwa saya adalah pemilik sah, pencipta asli, atau memiliki kewenangan resmi penuh atas karya musik ini.
                        </span>
                    </label>

                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="terms_accepted" id="terms-check" value="1" required class="mt-1 rounded bg-dark-base border-dark-border text-svara-purple focus:ring-0">
                        <span class="text-xs text-svara-muted leading-relaxed">
                            <strong class="text-white">Persetujuan Ketentuan Kurasi:</strong> Saya memahami bahwa lagu akan melewati proses audit manual oleh kurator SVARA. Kurator berhak menyetujui, menolak dengan catatan, atau meminta perbaikan jika dokumen tidak valid.
                        </span>
                    </label>
                </div>
            </div>

            <!-- Form Navigation Buttons (Previous / Next / Submit) -->
            <div class="flex items-center justify-between pt-6 border-t border-dark-border">
                <button type="button" id="prev-btn" onclick="prevStep()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-dark-border text-xs font-semibold text-svara-muted hover:text-white hover:bg-dark-base transition hidden">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Sebelumnya</span>
                </button>
                <div class="ml-auto flex items-center gap-3">
                    <button type="button" id="next-btn" onclick="nextStep()" class="inline-flex items-center gap-2 bg-gradient-to-r from-svara-purple to-svara-cyan hover:opacity-95 text-white text-xs font-bold px-6 py-3 rounded-xl shadow-lg shadow-purple-600/30 transition transform hover:-translate-y-0.5">
                        <span>Langkah Selanjutnya</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                    <button type="submit" id="submit-btn" class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-500 to-svara-cyan hover:opacity-95 text-white text-xs font-bold px-7 py-3 rounded-xl shadow-lg shadow-emerald-600/30 transition transform hover:-translate-y-0.5 hidden">
                        <i data-lucide="check-circle" class="w-4 h-4"></i>
                        <span>Kirim Pengajuan Lagu</span>
                    </button>
                </div>
            </div>

        </form>
    </div>

</div>

@push('scripts')
<script>
    let currentStep = 1;
    const totalSteps = 3;

    function showAlert(msg) {
        const alertBox = document.getElementById('inline-validation-alert');
        const msgEl = document.getElementById('inline-validation-message');
        msgEl.textContent = msg;
        alertBox.classList.remove('hidden');
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function clearAlert() {
        const alertBox = document.getElementById('inline-validation-alert');
        alertBox.classList.add('hidden');
    }

    function updateStepUI() {
        clearAlert();
        document.querySelectorAll('.step-panel').forEach(p => p.classList.add('hidden'));
        document.getElementById(`step-${currentStep}`).classList.remove('hidden');

        const bar = document.getElementById('step-progress-bar');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        const submitBtn = document.getElementById('submit-btn');

        // Update tabs visual
        for (let i = 1; i <= 3; i++) {
            const tab = document.getElementById(`step-tab-1`);
            const num = document.getElementById(`step-num-1`);
            const currentTab = document.getElementById(`step-tab-${i}`);
            const currentNum = document.getElementById(`step-num-${i}`);
            
            if (i === currentStep) {
                currentTab.className = 'step-tab flex items-center gap-2.5 p-2 sm:p-3 rounded-2xl bg-svara-purple/20 border border-svara-purple/40 text-white transition-all';
                currentNum.className = 'w-7 h-7 rounded-xl bg-svara-purple text-white font-bold text-xs flex items-center justify-center flex-shrink-0';
            } else if (i < currentStep) {
                currentTab.className = 'step-tab flex items-center gap-2.5 p-2 sm:p-3 rounded-2xl bg-dark-base border border-emerald-500/30 text-emerald-400 transition-all';
                currentNum.className = 'w-7 h-7 rounded-xl bg-emerald-500/20 text-emerald-400 font-bold text-xs flex items-center justify-center flex-shrink-0';
            } else {
                currentTab.className = 'step-tab flex items-center gap-2.5 p-2 sm:p-3 rounded-2xl bg-dark-base border border-dark-border text-svara-muted transition-all';
                currentNum.className = 'w-7 h-7 rounded-xl bg-dark-card text-svara-muted font-bold text-xs flex items-center justify-center flex-shrink-0';
            }
        }

        if (currentStep === 1) {
            bar.style.width = '33%';
            prevBtn.classList.add('hidden');
            nextBtn.classList.remove('hidden');
            submitBtn.classList.add('hidden');
        } else if (currentStep === 2) {
            bar.style.width = '66%';
            prevBtn.classList.remove('hidden');
            nextBtn.classList.remove('hidden');
            submitBtn.classList.add('hidden');
        } else if (currentStep === 3) {
            bar.style.width = '100%';
            prevBtn.classList.remove('hidden');
            nextBtn.classList.add('hidden');
            submitBtn.classList.remove('hidden');
        }
        lucide.createIcons();
    }

    function nextStep() {
        clearAlert();
        if (currentStep === 1) {
            const audio = document.getElementById('audio-input');
            const cover = document.getElementById('cover-input');
            if (!audio.files || audio.files.length === 0) {
                showAlert('Silakan pilih berkas audio terlebih dahulu sebelum melanjutkan.');
                return;
            }
            if (!cover.files || cover.files.length === 0) {
                showAlert('Silakan pilih cover seni / artwork lagu terlebih dahulu.');
                return;
            }
        } else if (currentStep === 2) {
            const title = document.getElementById('song-title');
            const genre = document.getElementById('song-genre');
            const artist = document.getElementById('song-artist');
            if (!title.value.trim()) {
                showAlert('Judul lagu wajib diisi.');
                title.focus();
                return;
            }
            if (!genre.value) {
                showAlert('Silakan pilih salah satu genre musik.');
                genre.focus();
                return;
            }
            if (!artist.value.trim()) {
                showAlert('Nama artis / penampil wajib diisi.');
                artist.focus();
                return;
            }
        }

        if (currentStep < totalSteps) {
            currentStep++;
            updateStepUI();
        }
    }

    function prevStep() {
        if (currentStep > 1) {
            currentStep--;
            updateStepUI();
        }
    }

    function handleAudioSelect(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
            document.getElementById('audio-filename').textContent = file.name;
            document.getElementById('audio-filesize').textContent = `Ukuran: ${sizeMB} MB • Format: ${file.name.split('.').pop().toUpperCase()}`;
            document.getElementById('audio-selected-info').classList.remove('hidden');
            clearAlert();
        }
    }

    function handleCoverSelect(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('cover-preview-img').src = e.target.result;
                document.getElementById('cover-filename').textContent = file.name;
                document.getElementById('cover-empty-state').classList.add('hidden');
                document.getElementById('cover-preview-state').classList.remove('hidden');
                clearAlert();
                lucide.createIcons();
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
@endsection
