@extends('layouts.musician')

@section('title', 'Profil & Pengaturan Akun ? SVARA')
@section('page_title', 'Profil Musisi & Pengaturan Akun')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-dark-card border border-dark-border rounded-3xl overflow-hidden shadow-2xl">
        <div class="h-1 bg-gradient-to-r from-svara-purple via-indigo-500 to-svara-cyan"></div>

        <div class="p-6 sm:p-10 space-y-6">
            <div>
                <span class="text-xs uppercase font-bold text-svara-cyan tracking-wider">Identitas Musisi</span>
                <h1 class="text-2xl font-extrabold text-white mt-1">Pengaturan Profil Musisi</h1>
                <p class="text-xs text-svara-muted mt-1">Perbarui informasi publik, foto avatar, dan kontak yang ditampilkan pada profil karya Anda</p>
            </div>

            <form action="{{ route('musician.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Avatar Preview & Upload -->
                <div class="flex items-center gap-5 p-4 rounded-2xl bg-dark-base/60 border border-dark-border">
                    <img id="avatar-preview" src="{{ $profile->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=8B5CF6&color=fff&size=120' }}" 
                         alt="{{ $user->name }}"
                         class="w-20 h-20 rounded-2xl object-cover border-2 border-svara-purple/50 shadow-lg flex-shrink-0">
                    <div class="flex-1 space-y-1">
                        <label class="block text-xs font-semibold text-white">Foto Profil / Avatar Musisi</label>
                        <p class="text-[11px] text-svara-muted mb-2">Format: JPG, PNG, WEBP &bull; Disarankan rasio 1:1 persegi</p>
                        <input type="file" name="avatar" id="avatar-input" accept="image/*" onchange="previewAvatar(this)"
                               class="text-xs text-svara-muted file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-dark-card file:text-svara-cyan hover:file:bg-dark-hover file:cursor-pointer cursor-pointer">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Nama Lengkap Asli <span class="text-rose-400">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full bg-dark-base text-white text-sm px-4 py-3 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Nama Panggung / Artis</label>
                        <input type="text" name="stage_name" value="{{ old('stage_name', $user->stage_name ?? $user->name) }}"
                               class="w-full bg-dark-base text-white text-sm px-4 py-3 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Email Akun (Tidak dapat diubah)</label>
                    <input type="email" value="{{ $user->email }}" disabled
                           class="w-full bg-dark-base/40 text-svara-muted text-sm px-4 py-3 rounded-xl border border-dark-border/50 cursor-not-allowed">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Kota / Lokasi Asal</label>
                        <input type="text" name="location" value="{{ old('location', $profile->location ?? '') }}" placeholder="Contoh: Jakarta Selatan, Jawa Barat"
                               class="w-full bg-dark-base text-white text-sm px-4 py-3 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Nomor Kontak / WhatsApp</label>
                        <input type="text" name="contact_number" value="{{ old('contact_number', $profile->contact_number ?? '') }}" placeholder="Contoh: 081234567890"
                               class="w-full bg-dark-base text-white text-sm px-4 py-3 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Bio Singkat Musisi</label>
                    <textarea name="bio" rows="3" class="w-full bg-dark-base text-white text-xs p-3.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple transition"
                              placeholder="Ceritakan perjalanan bermusik, warna musik, atau kisah di balik karya-karya Anda...">{{ old('bio', $profile->bio ?? '') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Tautan Media Sosial / Website Resmi (Opsional)</label>
                    <input type="text" name="social_links" value="{{ old('social_links', $profile->social_links ?? '') }}" placeholder="https://instagram.com/... atau https://spotify.com/..."
                           class="w-full bg-dark-base text-white text-sm px-4 py-3 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple transition">
                </div>

                <div class="pt-4 flex items-center justify-between border-t border-dark-border">
                    <a href="{{ route('musician.dashboard') }}" class="text-xs text-svara-muted hover:text-white transition">
                        Batal
                    </a>
                    <button type="submit" class="bg-gradient-to-r from-svara-purple to-svara-cyan hover:opacity-95 text-white text-xs font-bold px-6 py-3 rounded-xl transition shadow-lg shadow-purple-600/30 transform hover:-translate-y-0.5">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatar-preview').src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection
