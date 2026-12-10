<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Musisi — SVARA')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        dark: {
                            base: '#0B0B12',
                            sidebar: '#12121C',
                            card: '#191925',
                            hover: '#222232',
                            border: '#28283C',
                        },
                        svara: {
                            purple: '#8B5CF6',
                            purpleDark: '#6D28D9',
                            cyan: '#22D3EE',
                            text: '#F8FAFC',
                            muted: '#A1A1B5',
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { background-color: #0B0B12; color: #F8FAFC; font-family: 'Plus Jakarta Sans', sans-serif; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-thumb { background: #28283C; border-radius: 4px; }
        .svara-logo-glow {
            filter: drop-shadow(0 0 8px rgba(139,92,246,0.7)) drop-shadow(0 0 3px rgba(34,211,238,0.4));
        }
        #mobile-musician-panel {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-dark-base text-svara-text min-h-screen flex">

    <!-- ══ MOBILE SIDEBAR DRAWER (< md) ══ -->
    <div id="mobile-musician-overlay" class="fixed inset-0 z-50 hidden">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/75 backdrop-blur-sm" onclick="closeMusicianMobileSidebar()"></div>

        <!-- Sliding Panel -->
        <aside id="mobile-musician-panel" class="absolute left-0 top-0 h-full w-72 bg-dark-sidebar border-r border-dark-border flex flex-col justify-between p-4 select-none transform -translate-x-full overflow-y-auto z-10">
            <div>
                <!-- Brand & Close Button -->
                <div class="flex items-center justify-between mb-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 px-2 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-svara-purple to-svara-cyan flex items-center justify-center shadow-lg shadow-purple-500/20 svara-logo-glow">
                            <i data-lucide="music-2" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <span class="text-xl font-bold tracking-wider text-white">SVARA</span>
                            <span class="block text-[10px] tracking-widest text-svara-cyan uppercase font-semibold">Artist Studio</span>
                        </div>
                    </a>
                    <button onclick="closeMusicianMobileSidebar()" class="w-8 h-8 rounded-lg bg-dark-card border border-dark-border flex items-center justify-center text-svara-muted hover:text-white" aria-label="Tutup menu">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Musician Mini Card -->
                <div class="bg-dark-card border border-dark-border p-3 rounded-2xl mb-6 flex items-center gap-3">
                    <img src="{{ auth()->user()->avatar_url }}" 
                         class="w-11 h-11 rounded-xl object-cover border border-svara-purple/30">
                    <div class="overflow-hidden">
                        <div class="font-bold text-sm text-white truncate">{{ auth()->user()->displayName }}</div>
                        <div class="text-[11px] text-svara-muted flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Musisi Aktif
                        </div>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="space-y-1">
                    <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-svara-muted mb-2">Menu Musisi</div>
                    
                    <a href="{{ route('musician.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('musician.dashboard') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Ringkasan Studio</span>
                    </a>

                    <a href="{{ route('musician.songs.create') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('musician.songs.create') ? 'bg-gradient-to-r from-svara-purple to-svara-cyan text-white shadow-lg shadow-purple-900/40' : 'text-svara-cyan hover:bg-dark-card' }}">
                        <i data-lucide="upload" class="w-4 h-4"></i>
                        <span>Ajukan Lagu Baru</span>
                    </a>

                    <a href="{{ route('musician.songs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('musician.songs.index*') && !request()->routeIs('musician.songs.create') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                        <i data-lucide="disc" class="w-4 h-4"></i>
                        <span>Karya Saya</span>
                    </a>

                    <a href="{{ route('musician.transactions.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('musician.transactions.*') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        <span>Transaksi Lisensi</span>
                    </a>

                    <a href="{{ route('musician.certificates.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('musician.certificates.*') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                        <i data-lucide="award" class="w-4 h-4"></i>
                        <span>Bukti Publikasi (PDF)</span>
                    </a>

                    <div class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-svara-muted">Akun</div>

                    <a href="{{ route('musician.profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('musician.profile') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        <span>Profil & Pengaturan</span>
                    </a>
                </nav>
            </div>

            <div class="pt-4 border-t border-dark-border space-y-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-svara-muted hover:text-white hover:bg-dark-card transition">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Kembali ke Halaman Publik</span>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-rose-400 hover:bg-rose-500/10 transition">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span>Keluar Akun</span>
                    </button>
                </form>
            </div>
        </aside>
    </div>

    <!-- ══ DESKTOP SIDEBAR (≥ md) ══ -->
    <aside class="w-64 bg-dark-sidebar border-r border-dark-border flex-shrink-0 hidden md:flex flex-col justify-between p-4 select-none">
        <div>
            <!-- Brand -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-2 py-3 mb-6 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-svara-purple to-svara-cyan flex items-center justify-center shadow-lg shadow-purple-500/20 svara-logo-glow">
                    <i data-lucide="music-2" class="w-5 h-5 text-white"></i>
                </div>
                <div>
                    <span class="text-xl font-bold tracking-wider text-white">SVARA</span>
                    <span class="block text-[10px] tracking-widest text-svara-cyan uppercase font-semibold">Artist Studio</span>
                </div>
            </a>

            <!-- Musician Mini Card -->
            <div class="bg-dark-card border border-dark-border p-3 rounded-2xl mb-6 flex items-center gap-3">
                <img src="{{ auth()->user()->avatar_url }}" 
                     class="w-11 h-11 rounded-xl object-cover border border-svara-purple/30">
                <div class="overflow-hidden flex-1">
                    <div class="font-bold text-sm text-white truncate">{{ auth()->user()->displayName }}</div>
                    <div class="text-[11px] text-svara-muted flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Musisi Aktif
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="space-y-1">
                <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-svara-muted mb-2">Menu Musisi</div>
                
                <a href="{{ route('musician.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('musician.dashboard') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    <span>Ringkasan Studio</span>
                </a>

                <a href="{{ route('musician.songs.create') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('musician.songs.create') ? 'bg-gradient-to-r from-svara-purple to-svara-cyan text-white shadow-lg shadow-purple-900/40' : 'text-svara-cyan hover:bg-dark-card' }}">
                    <i data-lucide="upload" class="w-4 h-4"></i>
                    <span>Ajukan Lagu Baru</span>
                </a>

                <a href="{{ route('musician.songs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('musician.songs.index*') && !request()->routeIs('musician.songs.create') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                    <i data-lucide="disc" class="w-4 h-4"></i>
                    <span>Karya Saya</span>
                </a>

                <a href="{{ route('musician.transactions.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('musician.transactions.*') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    <span>Transaksi Lisensi</span>
                </a>

                <a href="{{ route('musician.certificates.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('musician.certificates.*') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                    <i data-lucide="award" class="w-4 h-4"></i>
                    <span>Bukti Publikasi (PDF)</span>
                </a>

                <div class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-wider text-svara-muted">Akun</div>

                <a href="{{ route('musician.profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ request()->routeIs('musician.profile') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                    <i data-lucide="user" class="w-4 h-4"></i>
                    <span>Profil & Pengaturan</span>
                </a>
            </nav>
        </div>

        <!-- Bottom Actions -->
        <div class="pt-4 border-t border-dark-border space-y-2">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-svara-muted hover:text-white hover:bg-dark-card transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Halaman Publik</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium text-rose-400 hover:bg-rose-500/10 transition">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    <span>Keluar Akun</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Studio Content Area -->
    <div class="flex-1 flex flex-col h-screen overflow-y-auto pb-24">
        <!-- Top Studio Bar -->
        <header class="sticky top-0 z-40 bg-dark-base/80 backdrop-blur-md border-b border-dark-border px-4 sm:px-8 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <!-- Mobile Menu Button -->
                <button onclick="openMusicianMobileSidebar()" class="w-9 h-9 rounded-xl bg-dark-card border border-dark-border flex items-center justify-center text-svara-muted hover:text-white transition md:hidden" aria-label="Buka menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <h2 class="text-base sm:text-lg font-bold text-white tracking-wide truncate">@yield('page_title', 'Studio Musisi')</h2>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('musician.songs.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-svara-purple to-svara-cyan hover:opacity-95 text-white text-xs font-semibold px-4 py-2 rounded-xl shadow-md shadow-purple-600/30 transition">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Ajukan Lagu</span>
                </a>
            </div>
        </header>

        <!-- Flash alerts -->
        <div class="px-4 sm:px-8 pt-4">
            @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-950/40 border border-emerald-500/40 text-emerald-300 px-4 py-3 rounded-2xl text-sm mb-4 shadow-lg">
                    <i data-lucide="check-circle-2" class="w-5 h-5 flex-shrink-0 text-emerald-400"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error') || (isset($errors) && $errors->any()))
                <div class="flex items-start gap-3 bg-rose-950/40 border border-rose-500/40 text-rose-300 px-4 py-3 rounded-2xl text-sm mb-4 shadow-lg">
                    <i data-lucide="alert-triangle" class="w-5 h-5 flex-shrink-0 text-rose-400 mt-0.5"></i>
                    <div>
                        @if(session('error')) <div>{{ session('error') }}</div> @endif
                        @if(isset($errors) && $errors->any())
                            <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-300/90">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <main class="flex-1 px-4 sm:px-8 py-6">
            @yield('content')
        </main>
    </div>

    <script>
        function openMusicianMobileSidebar() {
            const overlay = document.getElementById('mobile-musician-overlay');
            const panel = document.getElementById('mobile-musician-panel');
            overlay.classList.remove('hidden');
            setTimeout(() => {
                panel.classList.remove('-translate-x-full');
            }, 10);
        }

        function closeMusicianMobileSidebar() {
            const panel = document.getElementById('mobile-musician-panel');
            panel.classList.add('-translate-x-full');
            setTimeout(() => {
                document.getElementById('mobile-musician-overlay').classList.add('hidden');
            }, 300);
        }

        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
    @stack('scripts')
</body>
</html>

