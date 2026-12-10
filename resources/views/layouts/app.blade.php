<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SVARA â€” Digital Music Platform')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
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

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            background-color: #0B0B12;
            color: #F8FAFC;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0B0B12;
        }
        ::-webkit-scrollbar-thumb {
            background: #28283C;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #8B5CF6;
        }
        /* Range input â€“ purple thumb with glow */
        input[type=range] { -webkit-appearance: none; appearance: none; background: transparent; }
        input[type=range]::-webkit-slider-runnable-track { height: 4px; border-radius: 4px; background: #28283C; }
        input[type=range]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 14px; height: 14px;
            margin-top: -5px;
            border-radius: 50%;
            background: #8B5CF6;
            cursor: pointer;
            box-shadow: 0 0 8px rgba(139,92,246,0.6);
            transition: background 0.2s, box-shadow 0.2s;
        }
        input[type=range]::-moz-range-track  { height: 4px; border-radius: 4px; background: #28283C; }
        input[type=range]::-moz-range-thumb  {
            width: 14px; height: 14px;
            border-radius: 50%;
            background: #8B5CF6;
            cursor: pointer;
            border: none;
            box-shadow: 0 0 8px rgba(139,92,246,0.6);
        }
        input[type=range]:hover::-webkit-slider-thumb {
            background: #22D3EE;
            box-shadow: 0 0 10px rgba(34,211,238,0.55);
        }
        input[type=range]:hover::-moz-range-thumb {
            background: #22D3EE;
            box-shadow: 0 0 10px rgba(34,211,238,0.55);
        }
        input[type=range]:active::-webkit-slider-thumb {
            box-shadow: 0 0 14px rgba(139,92,246,0.9);
        }
        /* Logo icon glow */
        .svara-logo-glow {
            filter: drop-shadow(0 0 8px rgba(139,92,246,0.7)) drop-shadow(0 0 3px rgba(34,211,238,0.4));
        }
        /* Mobile sidebar transition */
        #mobile-sidebar-panel {
            transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-dark-base text-svara-text min-h-screen flex flex-col">
@php
    $activeUser = auth('admin')->user() ?? auth('musisi')->user() ?? auth('pendengar')->user();
@endphp

    <!-- ══ MOBILE SIDEBAR DRAWER (< md) ══ -->
    <div id="mobile-sidebar-overlay" class="fixed inset-0 z-50 hidden md:hidden">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/75 backdrop-blur-sm" onclick="closeMobileSidebar()"></div>

        <!-- Sliding Panel -->
        <aside id="mobile-sidebar-panel" class="absolute left-0 top-0 h-full w-72 bg-dark-sidebar border-r border-dark-border flex flex-col justify-between p-4 pb-28 select-none transform -translate-x-full overflow-y-auto z-10">
            <div>
                <!-- Brand & Close Button -->
                <div class="flex items-center justify-between mb-5 px-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <svg width="36" height="36" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="svara-logo-glow flex-shrink-0">
                            <defs><linearGradient id="mLogoGrad" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" style="stop-color:#8B5CF6"/><stop offset="50%" style="stop-color:#6D28D9"/><stop offset="100%" style="stop-color:#22D3EE"/></linearGradient></defs>
                            <circle cx="32" cy="32" r="30" fill="none" stroke="url(#mLogoGrad)" stroke-width="1.5" opacity="0.3"/>
                            <path d="M42 18C42 18 38 14 32 14C24 14 20 19 20 24C20 29 24 31 32 33C40 35 44 37 44 42C44 47 39 50 32 50C25 50 22 46 22 46" stroke="url(#mLogoGrad)" stroke-width="4" stroke-linecap="round" fill="none"/>
                            <line x1="14" y1="32" x2="18" y2="32" stroke="#22D3EE" stroke-width="2" stroke-linecap="round" opacity="0.6"/>
                            <line x1="46" y1="32" x2="50" y2="32" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" opacity="0.6"/>
                        </svg>
                        <div>
                            <span class="text-xl font-bold tracking-wider text-white">SVARA</span>
                            <span class="block text-[10px] tracking-widest text-svara-cyan uppercase font-semibold">Music Platform</span>
                        </div>
                    </a>
                    <button onclick="closeMobileSidebar()" class="w-8 h-8 rounded-lg bg-dark-card border border-dark-border flex items-center justify-center text-svara-muted hover:text-white" aria-label="Tutup menu">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Navigation Groups -->
                <nav class="space-y-4">
                    <!-- Menu Utama -->
                    <div class="space-y-1">
                        <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-svara-muted mb-1.5">Menu Utama</div>
                        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('home') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                            <i data-lucide="home" class="w-4 h-4"></i>
                            <span>Beranda</span>
                        </a>
                        <a href="{{ route('explore') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('explore') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                            <i data-lucide="compass" class="w-4 h-4"></i>
                            <span>Jelajahi Musik</span>
                        </a>
                    </div>

                    <!-- Portals Based on Auth -->
                    @if($activeUser)
                        @if($activeUser->isPengunjung())
                        <div class="space-y-1">
                            <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-svara-cyan mb-1.5">Portal Pendengar</div>
                            <a href="{{ route('pengunjung.profil') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('pengunjung.*') ? 'bg-dark-card text-svara-cyan border border-svara-cyan/30' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                                <i data-lucide="user" class="w-4 h-4"></i>
                                <span>Profil Saya</span>
                            </a>
                        </div>
                        @endif

                        @if($activeUser->isMusician())
                        <div class="space-y-1">
                            <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-svara-cyan mb-1.5">Portal Musisi</div>
                            <a href="{{ route('musician.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->is('musician*') ? 'bg-dark-card text-svara-cyan border border-svara-cyan/30' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                <span>Dashboard Musisi</span>
                            </a>
                            <a href="{{ route('musician.songs.create') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm text-svara-purple hover:bg-svara-purple/10 transition-colors">
                                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                                <span>Ajukan Karya Baru</span>
                            </a>
                        </div>
                        @endif

                        @if($activeUser->isAdmin())
                        <div class="space-y-1">
                            <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-rose-400 mb-1.5">Portal Admin</div>
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->is('admin*') ? 'bg-dark-card text-rose-400 border border-rose-500/30' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                                <i data-lucide="shield-alert" class="w-4 h-4"></i>
                                <span>Dashboard Admin</span>
                            </a>
                            <a href="{{ route('admin.songs.queue') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm text-amber-400 hover:bg-amber-400/10 transition-colors">
                                <i data-lucide="list-music" class="w-4 h-4"></i>
                                <span>Antrean Kurasi</span>
                            </a>
                        </div>
                        @endif
                    @endif
                </nav>
            </div>

            <!-- User Status in Bottom Mobile Sidebar -->
            <div class="pt-4 border-t border-dark-border mt-auto">
                @if($activeUser)
                    <div class="flex items-center gap-3 p-2 rounded-xl bg-dark-card border border-dark-border mb-3">
                        <img src="{{ $activeUser->avatar_url }}" 
                             alt="{{ $activeUser->displayName }}" 
                             class="w-10 h-10 rounded-xl object-cover border border-svara-purple/40">
                        <div class="overflow-hidden flex-1">
                            <div class="text-sm font-bold text-white truncate">{{ $activeUser->displayName }}</div>
                            <div class="text-[11px] font-medium text-svara-cyan capitalize">
                                @if($activeUser->isAdmin())
                                    Admin Kurator
                                @elseif($activeUser->isMusician())
                                    Musisi Svara
                                @else
                                    Pendengar
                                @endif
                            </div>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 py-2 px-3 rounded-xl text-xs font-medium text-rose-400 hover:bg-rose-500/10 transition-colors">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span>Keluar Akun</span>
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}" class="text-center py-2 px-3 rounded-xl border border-dark-border text-xs font-medium text-white hover:bg-dark-card transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="text-center py-2 px-3 rounded-xl bg-svara-purple text-xs font-semibold text-white hover:bg-svara-purpleDark transition-colors">
                            Daftar
                        </a>
                    </div>
                @endif
            </div>
        </aside>
    </div>

    <div class="flex-1 flex overflow-hidden">
        <!-- Sidebar Navigation -->
        <aside class="w-64 bg-dark-sidebar border-r border-dark-border flex-shrink-0 hidden md:flex md:flex-col justify-between pt-5 pb-24 px-4 select-none h-screen sticky top-0">
            <div class="flex-1 overflow-y-auto pr-1">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 mb-5 group">
                    <svg width="40" height="40" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="svara-logo-glow group-hover:scale-105 transition-transform flex-shrink-0">
                        <defs><linearGradient id="sLogoGrad" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" style="stop-color:#8B5CF6"/><stop offset="50%" style="stop-color:#6D28D9"/><stop offset="100%" style="stop-color:#22D3EE"/></linearGradient></defs>
                        <circle cx="32" cy="32" r="30" fill="none" stroke="url(#sLogoGrad)" stroke-width="1.5" opacity="0.3"/>
                        <path d="M42 18C42 18 38 14 32 14C24 14 20 19 20 24C20 29 24 31 32 33C40 35 44 37 44 42C44 47 39 50 32 50C25 50 22 46 22 46" stroke="url(#sLogoGrad)" stroke-width="4" stroke-linecap="round" fill="none"/>
                        <line x1="14" y1="32" x2="18" y2="32" stroke="#22D3EE" stroke-width="2" stroke-linecap="round" opacity="0.6"/>
                        <line x1="46" y1="32" x2="50" y2="32" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" opacity="0.6"/>
                    </svg>
                    <div>
                        <span class="text-xl font-bold tracking-wider text-white">SVARA</span>
                        <span class="block text-[10px] tracking-widest text-svara-cyan uppercase font-semibold">Music Platform</span>
                    </div>
                </a>

                <!-- Navigation Groups -->
                <nav class="space-y-4">
                    <!-- Menu Utama -->
                    <div class="space-y-1">
                        <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-svara-muted mb-1.5">Menu Utama</div>
                        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('home') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                            <i data-lucide="home" class="w-4 h-4"></i>
                            <span>Beranda</span>
                        </a>
                        <a href="{{ route('explore') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('explore') ? 'bg-svara-purple text-white shadow-lg shadow-purple-900/40' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                            <i data-lucide="compass" class="w-4 h-4"></i>
                            <span>Jelajahi Musik</span>
                        </a>
                    </div>

                    <!-- Portals Based on Auth -->
                    @if($activeUser)
                        @if($activeUser->isPengunjung())
                        <div class="space-y-1">
                            <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-svara-cyan mb-1.5">Portal Pendengar</div>
                            <a href="{{ route('pengunjung.profil') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->routeIs('pengunjung.*') ? 'bg-dark-card text-svara-cyan border border-svara-cyan/30' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                                <i data-lucide="user" class="w-4 h-4"></i>
                                <span>Profil Saya</span>
                            </a>
                        </div>
                        @endif

                        @if($activeUser->isMusician())
                        <div class="space-y-1">
                            <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-svara-cyan mb-1.5">Portal Musisi</div>
                            <a href="{{ route('musician.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->is('musician*') ? 'bg-dark-card text-svara-cyan border border-svara-cyan/30' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                <span>Dashboard Musisi</span>
                            </a>
                            <a href="{{ route('musician.songs.create') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm text-svara-purple hover:bg-svara-purple/10 transition-colors">
                                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                                <span>Ajukan Karya Baru</span>
                            </a>
                        </div>
                        @endif

                        @if($activeUser->isAdmin())
                        <div class="space-y-1">
                            <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-rose-400 mb-1.5">Portal Admin</div>
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm transition-colors {{ request()->is('admin*') ? 'bg-dark-card text-rose-400 border border-rose-500/30' : 'text-svara-muted hover:text-white hover:bg-dark-card' }}">
                                <i data-lucide="shield-alert" class="w-4 h-4"></i>
                                <span>Dashboard Admin</span>
                            </a>
                            <a href="{{ route('admin.songs.queue') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm text-amber-400 hover:bg-amber-400/10 transition-colors">
                                <i data-lucide="list-music" class="w-4 h-4"></i>
                                <span>Antrean Kurasi</span>
                            </a>
                        </div>
                        @endif
                    @else
                        <!-- Promo Card for Guests -->
                        <div class="pt-2">
                            <div class="bg-gradient-to-br from-dark-card to-dark-hover p-4 rounded-2xl border border-dark-border text-center relative overflow-hidden">
                                {{-- Subtle decorative waveform --}}
                                <div class="absolute top-0 right-0 w-16 h-16 opacity-10">
                                    <svg viewBox="0 0 60 60" fill="none"><path d="M5,30 Q15,10 25,30 Q35,50 45,30 Q55,10 60,30" stroke="#22D3EE" stroke-width="2" fill="none"/></svg>
                                </div>
                                <div class="w-10 h-10 rounded-full bg-svara-purple/20 text-svara-purple flex items-center justify-center mx-auto mb-3">
                                    <i data-lucide="headphones" class="w-4 h-4"></i>
                                </div>
                                <h4 class="text-sm font-bold text-white mb-1">Musisi Independen?</h4>
                                <p class="text-xs text-svara-muted mb-3">Daftarkan karyamu, dapatkan kurasi & lisensi publikasi platform.</p>
                                <a href="{{ route('register') }}" class="block w-full py-2 px-3 bg-gradient-to-r from-svara-purple to-svara-cyan text-white text-xs font-semibold rounded-xl hover:opacity-95 shadow-md shadow-purple-500/20 transition-all duration-300">
                                    Mulai Ajukan Lagu
                                </a>
                            </div>
                        </div>
                    @endif
                </nav>
            </div>

            <!-- User Status in Bottom Sidebar -->
            <div class="pt-4 border-t border-dark-border flex-shrink-0 mt-auto">
                @if($activeUser)
                    <div class="flex items-center gap-3 p-2 rounded-xl bg-dark-card border border-dark-border mb-3">
                        <img src="{{ $activeUser->avatar_url }}" 
                             alt="{{ $activeUser->displayName }}" 
                             class="w-10 h-10 rounded-xl object-cover border border-svara-purple/40">
                        <div class="overflow-hidden flex-1">
                            <div class="text-sm font-bold text-white truncate">{{ $activeUser->displayName }}</div>
                            <div class="text-[11px] font-medium text-svara-cyan capitalize">
                                @if($activeUser->isAdmin())
                                    Admin Kurator
                                @elseif($activeUser->isMusician())
                                    Musisi Svara
                                @else
                                    Pendengar
                                @endif
                            </div>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 py-2 px-3 rounded-xl text-xs font-medium text-rose-400 hover:bg-rose-500/10 transition-colors">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span>Keluar Akun</span>
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}" class="text-center py-2 px-3 rounded-xl border border-dark-border text-xs font-medium text-white hover:bg-dark-card transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="text-center py-2 px-3 rounded-xl bg-svara-purple text-xs font-semibold text-white hover:bg-svara-purpleDark transition-colors">
                            Daftar
                        </a>
                    </div>
                @endif
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col h-screen overflow-y-auto pb-28">
            <!-- Top Navbar Header -->
            <header class="sticky top-0 z-40 bg-dark-base/80 backdrop-blur-md border-b border-dark-border px-6 py-4 flex items-center justify-between">
                <!-- Mobile Logo & Menu Toggle -->
                <div class="flex items-center gap-2 md:hidden">
                    <button onclick="openMobileSidebar()" class="w-9 h-9 rounded-xl bg-dark-card border border-dark-border flex items-center justify-center text-svara-muted hover:text-white transition mr-1" aria-label="Buka menu">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <svg width="32" height="32" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="svara-logo-glow flex-shrink-0">
                            <defs><linearGradient id="hLogoGrad" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" style="stop-color:#8B5CF6"/><stop offset="50%" style="stop-color:#6D28D9"/><stop offset="100%" style="stop-color:#22D3EE"/></linearGradient></defs>
                            <circle cx="32" cy="32" r="30" fill="none" stroke="url(#hLogoGrad)" stroke-width="1.5" opacity="0.3"/>
                            <path d="M42 18C42 18 38 14 32 14C24 14 20 19 20 24C20 29 24 31 32 33C40 35 44 37 44 42C44 47 39 50 32 50C25 50 22 46 22 46" stroke="url(#hLogoGrad)" stroke-width="4" stroke-linecap="round" fill="none"/>
                            <line x1="14" y1="32" x2="18" y2="32" stroke="#22D3EE" stroke-width="2" stroke-linecap="round" opacity="0.6"/>
                            <line x1="46" y1="32" x2="50" y2="32" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" opacity="0.6"/>
                        </svg>
                        <span class="font-bold text-lg text-white">SVARA</span>
                    </a>
                </div>

                <!-- Global Search Box -->
                <form action="{{ route('search') }}" method="GET" class="relative max-w-md w-full">
                    <i data-lucide="search" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul lagu, nama artis, atau genre..." 
                           class="w-full bg-dark-card text-white text-sm pl-10 pr-4 py-2 rounded-xl border border-dark-border focus:outline-none focus:border-svara-purple transition-colors placeholder:text-svara-muted/60">
                </form>

                <!-- Header Actions -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('explore') }}" class="hidden sm:flex items-center gap-1.5 text-xs font-medium text-svara-muted hover:text-white px-3 py-2 rounded-lg hover:bg-dark-card transition-colors">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5 text-svara-cyan"></i>
                        <span>Jelajahi</span>
                    </a>

                    @if($activeUser)
                        @if($activeUser->isMusician())
                            <a href="{{ route('musician.songs.create') }}" class="hidden sm:inline-flex items-center gap-2 bg-gradient-to-r from-svara-purple to-svara-purpleDark hover:opacity-90 text-white text-xs font-semibold px-4 py-2 rounded-xl transition shadow-md shadow-purple-600/30">
                                <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                                <span>Ajukan Lagu</span>
                            </a>
                        @elseif($activeUser->isPengunjung())
                            <a href="{{ route('pengunjung.profil') }}" class="inline-flex items-center gap-2 bg-dark-card hover:bg-dark-hover border border-dark-border text-white text-xs font-semibold px-3 py-2 rounded-xl transition">
                                <img src="{{ $activeUser->avatar_url }}" class="w-5 h-5 rounded-full object-cover">
                                <span>Profil Saya</span>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-xs font-medium text-svara-purple hover:underline px-2">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-svara-purple to-svara-cyan hover:opacity-95 text-white text-xs font-semibold px-4 py-2 rounded-xl transition shadow-md shadow-purple-600/20">
                            Daftar Akun
                        </a>
                    @endif
                </div>
            </header>

            <!-- Notification Messages -->
            <div class="px-6 pt-4">
                @if(session('success'))
                    <div class="flex items-center gap-3 bg-emerald-950/40 border border-emerald-500/40 text-emerald-300 px-4 py-3 rounded-2xl text-sm mb-4 animate-fade-in shadow-lg">
                        <i data-lucide="check-circle-2" class="w-5 h-5 flex-shrink-0 text-emerald-400"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error') || (isset($errors) && $errors->any()))
                    <div class="flex items-start gap-3 bg-rose-950/40 border border-rose-500/40 text-rose-300 px-4 py-3 rounded-2xl text-sm mb-4 animate-fade-in shadow-lg">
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

            <!-- Page Body -->
            <main class="flex-1 px-6 py-4">
                @yield('content')
            </main>

            <!-- Public Footer -->
            <footer class="mt-auto border-t border-dark-border px-8 py-8 text-xs text-svara-muted bg-dark-sidebar/40">
                <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <svg width="28" height="28" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0">
                            <defs><linearGradient id="fLogoGrad" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" style="stop-color:#8B5CF6"/><stop offset="50%" style="stop-color:#6D28D9"/><stop offset="100%" style="stop-color:#22D3EE"/></linearGradient></defs>
                            <circle cx="32" cy="32" r="30" fill="none" stroke="url(#fLogoGrad)" stroke-width="1.5" opacity="0.3"/>
                            <path d="M42 18C42 18 38 14 32 14C24 14 20 19 20 24C20 29 24 31 32 33C40 35 44 37 44 42C44 47 39 50 32 50C25 50 22 46 22 46" stroke="url(#fLogoGrad)" stroke-width="4" stroke-linecap="round" fill="none"/>
                        </svg>
                        <span class="font-bold text-white tracking-wider">SVARA</span>
                        <span class="text-[11px] text-svara-muted">&mdash; Platform Musik Digital & Kurasi Karya</span>
                    </div>
                    <div class="flex items-center gap-6">
                        <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                        <a href="{{ route('explore') }}" class="hover:text-white transition">Jelajahi</a>
                        <a href="{{ route('register') }}" class="hover:text-white transition">Ajukan Karya</a>
                        <span class="text-dark-border">|</span>
                        <span>Akademik Proyek &copy; {{ date('Y') }} Svara.</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
         PERSISTENT BOTTOM MUSIC PLAYER (HTML5 Audio API)
    â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ -->
    <div id="svara-player-bar" class="fixed bottom-0 left-0 right-0 z-50 bg-[#12121C]/95 backdrop-blur-xl border-t border-dark-border shadow-2xl transition-all">

        <!-- â•â• MOBILE COMPACT PLAYER (< md) â•â• -->
        <div class="flex md:hidden items-center gap-3 px-4 py-2.5">
            <!-- Cover -->
            <img id="player-cover-mobile" src="{{ asset('images/default-cover.svg') }}"
                 alt="Cover"
                 class="w-10 h-10 rounded-lg object-cover bg-dark-card border border-dark-border shadow-md flex-shrink-0">
            <!-- Title (truncated) -->
            <div class="flex-1 overflow-hidden">
                <div id="player-title-mobile" class="text-sm font-bold text-white truncate">Pilih lagu untuk memutar</div>
                <div id="player-artist-mobile" class="text-[11px] text-svara-muted truncate">SVARA Music Platform</div>
            </div>
            <!-- Play/Pause button -->
            <button id="player-play-btn-mobile" class="w-9 h-9 rounded-full bg-gradient-to-r from-svara-purple to-svara-cyan text-white flex items-center justify-center hover:scale-105 transition-transform shadow-lg shadow-purple-600/30 flex-shrink-0">
                <i id="player-play-icon-mobile" data-lucide="play" class="w-4 h-4 ml-0.5"></i>
            </button>
        </div>

        <!-- â•â• FULL DESKTOP PLAYER (â‰¥ md) â•â• -->
        <div class="hidden md:flex items-center justify-between px-4 py-3">
            <!-- Song Info Section -->
            <div class="flex items-center gap-3 w-1/4 min-w-[200px]">
                <img id="player-cover" src="{{ asset('images/default-cover.svg') }}"
                     alt="Cover"
                     class="w-12 h-12 rounded-xl object-cover bg-dark-card border border-dark-border shadow-md">
                <div class="overflow-hidden">
                    <div id="player-title" class="text-sm font-bold text-white truncate">Pilih lagu untuk memutar</div>
                    <div id="player-artist" class="text-xs text-svara-muted truncate">SVARA Music Platform</div>
                </div>
                <button id="player-like-btn" class="text-svara-muted hover:text-rose-500 transition-colors ml-2 hidden sm:block" title="Suka">
                    <i data-lucide="heart" class="w-4 h-4"></i>
                </button>
            </div>

            <!-- Center Controls & Progress Bar -->
            <div class="flex flex-col items-center max-w-xl w-2/4">
                <div class="flex items-center gap-4 mb-1">
                    <button id="player-prev-btn" class="text-svara-muted hover:text-white transition-colors" title="Lagu sebelumnya">
                        <i data-lucide="skip-back" class="w-4 h-4"></i>
                    </button>
                    <button id="player-play-btn" class="w-10 h-10 rounded-full bg-gradient-to-r from-svara-purple to-svara-cyan text-white flex items-center justify-center hover:scale-105 transition-transform shadow-lg shadow-purple-600/30">
                        <i id="player-play-icon" data-lucide="play" class="w-5 h-5 ml-0.5"></i>
                    </button>
                    <button id="player-next-btn" class="text-svara-muted hover:text-white transition-colors" title="Lagu berikutnya">
                        <i data-lucide="skip-forward" class="w-4 h-4"></i>
                    </button>
                </div>

                <div class="w-full flex items-center gap-2 text-[11px] text-svara-muted font-mono">
                    <span id="player-current-time">0:00</span>
                    <input id="player-progress" type="range" min="0" max="100" value="0"
                           class="flex-1 h-1 rounded-lg cursor-pointer">
                    <span id="player-duration">0:00</span>
                </div>
            </div>

            <!-- Right Side Volume Control -->
            <div class="flex items-center justify-end gap-3 w-1/4">
                <button id="player-mute-btn" class="text-svara-muted hover:text-white transition-colors">
                    <i id="player-volume-icon" data-lucide="volume-2" class="w-4 h-4"></i>
                </button>
                <input id="player-volume" type="range" min="0" max="1" step="0.05" value="0.8"
                       class="w-20 sm:w-28 h-1 rounded-lg cursor-pointer">
            </div>
        </div>

        <!-- Hidden Native HTML5 Audio Element -->
        <audio id="svara-native-audio" preload="metadata"></audio>
    </div>

    <!-- Player Logic Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });

        // Global Player Object
        window.SvaraPlayer = {
            audio: document.getElementById('svara-native-audio'),
            playBtn: document.getElementById('player-play-btn'),
            playIcon: document.getElementById('player-play-icon'),
            progressBar: document.getElementById('player-progress'),
            currentTimeEl: document.getElementById('player-current-time'),
            durationEl: document.getElementById('player-duration'),
            volumeBar: document.getElementById('player-volume'),
            titleEl: document.getElementById('player-title'),
            artistEl: document.getElementById('player-artist'),
            coverEl: document.getElementById('player-cover'),
            currentSong: null,
            playlist: [],

            formatTime(seconds) {
                if (isNaN(seconds) || seconds < 0) return "0:00";
                const mins = Math.floor(seconds / 60);
                const secs = Math.floor(seconds % 60);
                return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
            },

            playSong(song) {
                this.currentSong = song;
                this.titleEl.textContent = song.title;
                this.artistEl.textContent = song.artist || 'Musisi Svara';
                if (song.cover) {
                    this.coverEl.src = song.cover;
                }
                
                this.audio.src = song.audioUrl;
                this.audio.load();
                this.audio.play()
                    .then(() => {
                        this.updatePlayIcon(true);
                    })
                    .catch(e => {
                        console.warn("Autoplay blocked or audio load error:", e);
                    });
            },

            togglePlay() {
                if (!this.audio.src) {
                    // Try to play first song on page if available
                    const firstPlayBtn = document.querySelector('[data-audio-url]');
                    if (firstPlayBtn) {
                        firstPlayBtn.click();
                    }
                    return;
                }
                if (this.audio.paused) {
                    this.audio.play();
                    this.updatePlayIcon(true);
                } else {
                    this.audio.pause();
                    this.updatePlayIcon(false);
                }
            },

            updatePlayIcon(isPlaying) {
                if (isPlaying) {
                    this.playIcon.setAttribute('data-lucide', 'pause');
                    this.playIcon.classList.remove('ml-0.5');
                } else {
                    this.playIcon.setAttribute('data-lucide', 'play');
                    this.playIcon.classList.add('ml-0.5');
                }
                lucide.createIcons();
            }
        };

        // Audio Events
        const audio = window.SvaraPlayer.audio;
        const progress = window.SvaraPlayer.progressBar;
        const curTime = window.SvaraPlayer.currentTimeEl;
        const durTime = window.SvaraPlayer.durationEl;
        const vol = window.SvaraPlayer.volumeBar;

        audio.addEventListener('loadedmetadata', () => {
            durTime.textContent = window.SvaraPlayer.formatTime(audio.duration);
        });

        audio.addEventListener('timeupdate', () => {
            if (audio.duration) {
                const percent = (audio.currentTime / audio.duration) * 100;
                progress.value = percent;
                curTime.textContent = window.SvaraPlayer.formatTime(audio.currentTime);
            }
        });

        audio.addEventListener('ended', () => {
            window.SvaraPlayer.updatePlayIcon(false);
            progress.value = 0;
            curTime.textContent = "0:00";
        });

        progress.addEventListener('input', () => {
            if (audio.duration) {
                audio.currentTime = (progress.value / 100) * audio.duration;
            }
        });

        vol.addEventListener('input', () => {
            audio.volume = vol.value;
        });

        window.SvaraPlayer.playBtn.addEventListener('click', () => {
            window.SvaraPlayer.togglePlay();
        });

        // Mobile Sidebar Drawer Controls
        function openMobileSidebar() {
            const overlay = document.getElementById('mobile-sidebar-overlay');
            const panel = document.getElementById('mobile-sidebar-panel');
            if (overlay && panel) {
                overlay.classList.remove('hidden');
                setTimeout(() => {
                    panel.classList.remove('-translate-x-full');
                }, 10);
            }
        }

        function closeMobileSidebar() {
            const overlay = document.getElementById('mobile-sidebar-overlay');
            const panel = document.getElementById('mobile-sidebar-panel');
            if (overlay && panel) {
                panel.classList.add('-translate-x-full');
                setTimeout(() => {
                    overlay.classList.add('hidden');
                }, 300);
            }
        }

        // Global delegate for any element with data-audio-url
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-audio-url]');
            if (btn) {
                e.preventDefault();
                const song = {
                    id: btn.dataset.songId,
                    title: btn.dataset.songTitle,
                    artist: btn.dataset.songArtist,
                    cover: btn.dataset.songCover,
                    audioUrl: btn.dataset.audioUrl
                };
                window.SvaraPlayer.playSong(song);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>

