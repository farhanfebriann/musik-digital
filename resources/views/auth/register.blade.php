@extends('layouts.app')

@section('title', 'Buat Akun SVARA — Registrasi')

@section('content')
<!-- Background subtle glow -->
<div class="fixed inset-0 pointer-events-none overflow-hidden">
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-svara-purple/10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-svara-cyan/10 rounded-full blur-3xl"></div>
</div>

<div class="max-w-xl mx-auto py-6 relative z-10">
    <div class="bg-dark-card border border-dark-border rounded-3xl shadow-2xl shadow-purple-900/20 overflow-hidden">
        <!-- Top gradient bar -->
        <div class="h-1 bg-gradient-to-r from-svara-purple via-indigo-500 to-svara-cyan"></div>

        <div class="p-8 sm:p-10">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-svara-purple to-svara-cyan flex items-center justify-center mx-auto mb-4 shadow-lg shadow-purple-600/30">
                    <i data-lucide="user-plus" class="w-7 h-7 text-white"></i>
                </div>
                <h1 class="text-3xl font-extrabold text-white tracking-tight">Buat Akun SVARA</h1>
                <p class="text-xs text-svara-muted mt-2">Pilih peran akun Anda untuk memulai pengalaman di platform musik digital</p>
            </div>

            <!-- Role Selector Cards (Requirement 1: Pilihan Jenis Akun) -->
            <div class="mb-8">
                <div class="text-xs font-bold uppercase tracking-wider text-svara-muted text-center mb-3">Daftar sebagai</div>
                <div class="grid grid-cols-2 gap-3 p-1.5 bg-dark-base/80 rounded-2xl border border-dark-border">
                    <!-- Tab Pengunjung -->
                    <button type="button" 
                            id="tab-btn-pengunjung" 
                            onclick="switchRole('pengunjung')"
                            class="flex flex-col items-center justify-center py-3 px-4 rounded-xl transition-all {{ ($activeRole ?? 'pengunjung') === 'pengunjung' ? 'bg-gradient-to-r from-svara-cyan/20 to-blue-500/20 border border-svara-cyan text-white shadow-lg shadow-cyan-500/10' : 'text-svara-muted hover:text-white hover:bg-dark-card border border-transparent' }}">
                        <div class="flex items-center gap-2 font-bold text-sm">
                            <i data-lucide="headphones" class="w-4 h-4 text-svara-cyan"></i>
                            <span>Pengunjung</span>
                        </div>
                        <span class="text-[10px] text-svara-muted mt-0.5">Pendengar, Rating & Ulasan</span>
                    </button>

                    <!-- Tab Musisi -->
                    <button type="button" 
                            id="tab-btn-musisi" 
                            onclick="switchRole('musisi')"
                            class="flex flex-col items-center justify-center py-3 px-4 rounded-xl transition-all {{ ($activeRole ?? 'pengunjung') === 'musisi' ? 'bg-gradient-to-r from-svara-purple/20 to-indigo-500/20 border border-svara-purple text-white shadow-lg shadow-purple-500/10' : 'text-svara-muted hover:text-white hover:bg-dark-card border border-transparent' }}">
                        <div class="flex items-center gap-2 font-bold text-sm">
                            <i data-lucide="mic-2" class="w-4 h-4 text-svara-purple"></i>
                            <span>Musisi</span>
                        </div>
                        <span class="text-[10px] text-svara-muted mt-0.5">Ajukan Karya & Lisensi</span>
                    </button>
                </div>
            </div>

            <!-- ── FORM REGISTRASI PENGUNJUNG (Requirement 2) ────────────────── -->
            <div id="form-container-pengunjung" class="{{ ($activeRole ?? 'pengunjung') === 'pengunjung' ? '' : 'hidden' }}">
                <div class="bg-dark-base/40 border border-svara-cyan/20 rounded-2xl p-4 mb-6 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-svara-cyan/15 text-svara-cyan flex items-center justify-center flex-shrink-0">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                    </div>
                    <div class="text-xs">
                        <div class="font-bold text-white">Akun Pengunjung / Pendengar</div>
                        <p class="text-svara-muted text-[11px]">Dengarkan musik tanpa batas, berikan rating bintang, dan tulis komentar dengan profil identitas Anda.</p>
                    </div>
                </div>

                <form action="{{ route('pengunjung.register') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="account_type" value="pengunjung">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Nama Lengkap <span class="text-rose-400">*</span></label>
                            <div class="relative">
                                <i data-lucide="user" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                       placeholder="Nama Anda"
                                       class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-cyan">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Nama Pengguna (Username) <span class="text-rose-400">*</span></label>
                            <div class="relative">
                                <i data-lucide="at-sign" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                                <input type="text" name="username" value="{{ old('username') }}" required
                                       placeholder="username_anda"
                                       class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-cyan">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Alamat Email <span class="text-rose-400">*</span></label>
                        <div class="relative">
                            <i data-lucide="mail" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   placeholder="nama@domain.com"
                                   class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-cyan">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Kata Sandi (Min. 8) <span class="text-rose-400">*</span></label>
                            <div class="relative">
                                <i data-lucide="lock" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                                <input type="password" name="password" required
                                       placeholder="••••••••"
                                       class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-cyan">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Konfirmasi Sandi <span class="text-rose-400">*</span></label>
                            <div class="relative">
                                <i data-lucide="shield-check" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                                <input type="password" name="password_confirmation" required
                                       placeholder="••••••••"
                                       class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-cyan">
                            </div>
                        </div>
                    </div>

                    <!-- Foto Profil Opsional -->
                    <div>
                        <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">
                            Foto Profil <span class="text-svara-muted font-normal text-[11px]">(Opsional, JPG/PNG/WebP maks 2MB)</span>
                        </label>
                        <div class="flex items-center gap-3 bg-dark-base p-2.5 rounded-xl border border-dark-border">
                            <i data-lucide="image" class="w-5 h-5 text-svara-cyan ml-1"></i>
                            <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp"
                                   class="text-xs text-svara-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-dark-card file:text-white hover:file:bg-dark-hover cursor-pointer">
                        </div>
                    </div>

                    <!-- Checkbox persetujuan -->
                    <div class="pt-1">
                        <label class="flex items-start gap-2.5 cursor-pointer text-xs text-svara-muted">
                            <input type="checkbox" name="terms_accepted" value="1" required class="mt-0.5 rounded bg-dark-base border-dark-border text-svara-cyan focus:ring-0">
                            <span>Saya menyetujui <a href="#" class="text-svara-cyan underline">Syarat & Ketentuan</a> serta Kebijakan Privasi platform SVARA.</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-svara-cyan to-blue-600 hover:opacity-95 text-dark-base font-bold py-3 rounded-xl shadow-lg shadow-cyan-500/20 transition text-sm mt-3">
                        Daftar Sebagai Pengunjung
                    </button>
                </form>
            </div>

            <!-- ── FORM REGISTRASI MUSISI (Requirement 3) ───────────────────── -->
            <div id="form-container-musisi" class="{{ ($activeRole ?? 'pengunjung') === 'musisi' ? '' : 'hidden' }}">
                <div class="bg-dark-base/40 border border-svara-purple/20 rounded-2xl p-4 mb-6 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-svara-purple/15 text-svara-purple flex items-center justify-center flex-shrink-0">
                        <i data-lucide="mic" class="w-4 h-4"></i>
                    </div>
                    <div class="text-xs">
                        <div class="font-bold text-white">Akun Musisi / Pencipta Karya</div>
                        <p class="text-svara-muted text-[11px]">Ajukan karya musik original Anda, lewati kurasi profesional, dapatkan bukti publikasi resmi, dan bangun diskografi Anda.</p>
                    </div>
                </div>

                <form action="{{ route('musisi.register') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="account_type" value="musisi">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Nama Lengkap Asli <span class="text-rose-400">*</span></label>
                            <div class="relative">
                                <i data-lucide="user" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                       placeholder="Nama Lengkap KTP"
                                       class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Nama Panggung / Artis <span class="text-rose-400">*</span></label>
                            <div class="relative">
                                <i data-lucide="music" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                                <input type="text" name="stage_name" value="{{ old('stage_name') }}" required
                                       placeholder="Contoh: Kalandra / Reza M."
                                       class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Username <span class="text-rose-400">*</span></label>
                            <div class="relative">
                                <i data-lucide="at-sign" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                                <input type="text" name="username" value="{{ old('username') }}" required
                                       placeholder="musisi_username"
                                       class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Alamat Email <span class="text-rose-400">*</span></label>
                            <div class="relative">
                                <i data-lucide="mail" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                       placeholder="musisi@domain.com"
                                       class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Kata Sandi (Min. 8) <span class="text-rose-400">*</span></label>
                            <div class="relative">
                                <i data-lucide="lock" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                                <input type="password" name="password" required
                                       placeholder="••••••••"
                                       class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Konfirmasi Sandi <span class="text-rose-400">*</span></label>
                            <div class="relative">
                                <i data-lucide="shield-check" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                                <input type="password" name="password_confirmation" required
                                       placeholder="••••••••"
                                       class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Kota / Lokasi Asal</label>
                            <div class="relative">
                                <i data-lucide="map-pin" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                                <input type="text" name="location" value="{{ old('location') }}"
                                       placeholder="Jakarta, Bandung, dll"
                                       class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">
                                Foto Profil / Avatar <span class="text-svara-muted font-normal text-[11px]">(Opsional, maks 2MB)</span>
                            </label>
                            <div class="flex items-center gap-3 bg-dark-base p-2.5 rounded-xl border border-dark-border">
                                <i data-lucide="image" class="w-5 h-5 text-svara-purple ml-1"></i>
                                <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp"
                                       class="text-xs text-svara-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-dark-card file:text-white hover:file:bg-dark-hover cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <!-- Checkbox persetujuan -->
                    <div class="pt-1">
                        <label class="flex items-start gap-2.5 cursor-pointer text-xs text-svara-muted">
                            <input type="checkbox" name="terms_accepted" value="1" required class="mt-0.5 rounded bg-dark-base border-dark-border text-svara-purple focus:ring-0">
                            <span>Saya menyatakan bahwa saya adalah musisi/pencipta karya dan menyetujui <a href="#" class="text-svara-purple underline">Ketentuan Kurasi & Lisensi Publikasi</a> SVARA.</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-svara-purple to-svara-cyan hover:opacity-95 text-white font-bold py-3 rounded-xl shadow-lg shadow-purple-600/30 transition text-sm mt-3">
                        Daftar Sebagai Musisi
                    </button>
                </form>
            </div>

            <!-- Login footer link (Requirement 4) -->
            <div class="text-center mt-8 pt-6 border-t border-dark-border text-xs text-svara-muted">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-svara-cyan hover:underline ml-1">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function switchRole(role) {
        const pengunjungContainer = document.getElementById('form-container-pengunjung');
        const musisiContainer = document.getElementById('form-container-musisi');
        const tabPengunjung = document.getElementById('tab-btn-pengunjung');
        const tabMusisi = document.getElementById('tab-btn-musisi');

        if (role === 'pengunjung') {
            pengunjungContainer.classList.remove('hidden');
            musisiContainer.classList.add('hidden');

            tabPengunjung.className = "flex flex-col items-center justify-center py-3 px-4 rounded-xl transition-all bg-gradient-to-r from-svara-cyan/20 to-blue-500/20 border border-svara-cyan text-white shadow-lg shadow-cyan-500/10";
            tabMusisi.className = "flex flex-col items-center justify-center py-3 px-4 rounded-xl transition-all text-svara-muted hover:text-white hover:bg-dark-card border border-transparent";
            
            // update url without reload
            window.history.replaceState({}, '', "{{ route('pengunjung.register') }}");
        } else {
            pengunjungContainer.classList.add('hidden');
            musisiContainer.classList.remove('hidden');

            tabMusisi.className = "flex flex-col items-center justify-center py-3 px-4 rounded-xl transition-all bg-gradient-to-r from-svara-purple/20 to-indigo-500/20 border border-svara-purple text-white shadow-lg shadow-purple-500/10";
            tabPengunjung.className = "flex flex-col items-center justify-center py-3 px-4 rounded-xl transition-all text-svara-muted hover:text-white hover:bg-dark-card border border-transparent";

            // update url without reload
            window.history.replaceState({}, '', "{{ route('musisi.register') }}");
        }
        lucide.createIcons();
    }
</script>
@endpush
@endsection
