@extends('layouts.app')

@section('title', 'Profil Pengunjung — ' . $user->name)

@section('content')
<div class="max-w-4xl mx-auto space-y-8 py-4">

    <!-- Profile Header Card -->
    <div class="bg-gradient-to-br from-dark-card via-dark-card to-dark-base border border-dark-border rounded-3xl p-6 sm:p-8 flex flex-col sm:flex-row items-center sm:items-start gap-6 shadow-2xl relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-svara-cyan/10 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Avatar with glow border -->
        <div class="relative w-28 h-28 sm:w-32 sm:h-32 rounded-2xl overflow-hidden border-2 border-svara-cyan/40 shadow-xl flex-shrink-0 bg-dark-base group">
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
        </div>

        <div class="text-center sm:text-left flex-1 space-y-2">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-svara-cyan/15 text-svara-cyan border border-svara-cyan/30">
                <i data-lucide="headphones" class="w-3.5 h-3.5"></i>
                <span>Pengunjung / Pendengar Terdaftar</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">{{ $user->name }}</h1>
            <p class="text-xs text-svara-muted flex items-center justify-center sm:justify-start gap-3">
                <span class="text-svara-cyan font-mono font-medium">@<span>{{ $user->username }}</span></span>
                <span>&bull;</span>
                <span>{{ $user->email }}</span>
                <span>&bull;</span>
                <span>Bergabung {{ $user->created_at->translatedFormat('d F Y') }}</span>
            </p>

            <div class="pt-2 flex flex-wrap items-center justify-center sm:justify-start gap-4 text-xs">
                <div class="bg-dark-base/60 px-3.5 py-1.5 rounded-xl border border-dark-border flex items-center gap-2">
                    <i data-lucide="star" class="w-4 h-4 text-amber-400 fill-amber-400"></i>
                    <span class="text-white font-bold">{{ $totalRatings }}</span>
                    <span class="text-svara-muted">Rating Diberikan</span>
                </div>
                <div class="bg-dark-base/60 px-3.5 py-1.5 rounded-xl border border-dark-border flex items-center gap-2">
                    <i data-lucide="message-square" class="w-4 h-4 text-svara-purple"></i>
                    <span class="text-white font-bold">{{ $totalComments }}</span>
                    <span class="text-svara-muted">Komentar Aktif</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Forms Section (Two columns or Tabbed) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Form 1: Ubah Informasi Profil & Foto -->
        <div class="bg-dark-card border border-dark-border rounded-3xl p-6 sm:p-8 shadow-xl space-y-6">
            <div class="flex items-center gap-3 pb-4 border-b border-dark-border">
                <div class="w-10 h-10 rounded-xl bg-svara-cyan/15 text-svara-cyan flex items-center justify-center">
                    <i data-lucide="user-pen" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-white">Edit Informasi Profil</h2>
                    <p class="text-xs text-svara-muted">Ubah nama lengkap, username, dan foto profil Anda</p>
                </div>
            </div>

            <form action="{{ route('pengunjung.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Ganti Foto Profil</label>
                    <div class="flex items-center gap-3 bg-dark-base p-2.5 rounded-xl border border-dark-border">
                        <i data-lucide="camera" class="w-5 h-5 text-svara-cyan ml-1"></i>
                        <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp"
                               class="text-xs text-svara-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-dark-card file:text-white hover:file:bg-dark-hover cursor-pointer">
                    </div>
                    <span class="text-[10px] text-svara-muted mt-1 block">Format: JPG, JPEG, PNG, WebP (Maksimal 2 MB).</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full bg-dark-base text-white text-sm px-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-cyan">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Nama Pengguna (Username)</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-svara-muted text-sm font-mono">@</span>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" required
                               class="w-full bg-dark-base text-white text-sm pl-8 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-cyan font-mono">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Alamat Email</label>
                    <input type="email" value="{{ $user->email }}" disabled
                           class="w-full bg-dark-base/40 text-svara-muted text-sm px-4 py-2.5 rounded-xl border border-dark-border cursor-not-allowed">
                    <span class="text-[10px] text-svara-muted mt-1 block">Email tidak dapat diubah untuk keamanan akun.</span>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-gradient-to-r from-svara-cyan to-blue-600 hover:opacity-95 text-dark-base font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-cyan-500/20 transition text-xs">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>

        <!-- Form 2: Ganti Password -->
        <div class="bg-dark-card border border-dark-border rounded-3xl p-6 sm:p-8 shadow-xl space-y-6">
            <div class="flex items-center gap-3 pb-4 border-b border-dark-border">
                <div class="w-10 h-10 rounded-xl bg-svara-purple/15 text-svara-purple flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-white">Keamanan & Kata Sandi</h2>
                    <p class="text-xs text-svara-muted">Perbarui kata sandi akun dengan verifikasi kata sandi lama</p>
                </div>
            </div>

            <form action="{{ route('pengunjung.profil.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Kata Sandi Saat Ini</label>
                    <div class="relative">
                        <i data-lucide="key" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="password" name="current_password" required
                               placeholder="••••••••"
                               class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Kata Sandi Baru (Min. 8)</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="password" name="password" required
                               placeholder="••••••••"
                               class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Ulangi Kata Sandi Baru</label>
                    <div class="relative">
                        <i data-lucide="check-check" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="password" name="password_confirmation" required
                               placeholder="••••••••"
                               class="w-full bg-dark-base text-white text-sm pl-10 pr-4 py-2.5 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-gradient-to-r from-svara-purple to-svara-purpleDark hover:opacity-95 text-white font-bold py-2.5 px-4 rounded-xl shadow-lg shadow-purple-600/30 transition text-xs">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>
@endsection
