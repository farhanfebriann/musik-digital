@extends('layouts.app')

@section('title', 'Masuk ke Akun — SVARA')

@push('styles')
<style>
    /* ═══ LOGIN PAGE PREMIUM STYLES ═══ */

    /* Animated background glows */
    @keyframes glowPulse {
        0%, 100% { opacity: 0.4; transform: scale(1); }
        50% { opacity: 0.7; transform: scale(1.08); }
    }
    @keyframes glowDrift {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -20px) scale(1.05); }
        66% { transform: translate(-20px, 15px) scale(0.95); }
    }
    .login-glow-purple {
        animation: glowPulse 6s ease-in-out infinite, glowDrift 15s ease-in-out infinite;
    }
    .login-glow-cyan {
        animation: glowPulse 7s ease-in-out infinite 1s, glowDrift 18s ease-in-out infinite reverse;
    }

    /* Equalizer bars animation */
    @keyframes eqBar1 { 0%,100%{height:12px}50%{height:28px} }
    @keyframes eqBar2 { 0%,100%{height:20px}50%{height:10px} }
    @keyframes eqBar3 { 0%,100%{height:16px}50%{height:32px} }
    @keyframes eqBar4 { 0%,100%{height:24px}50%{height:14px} }
    @keyframes eqBar5 { 0%,100%{height:10px}50%{height:26px} }
    .eq-bar { border-radius: 2px; width: 3px; }
    .eq-bar-1 { animation: eqBar1 1.4s ease-in-out infinite; }
    .eq-bar-2 { animation: eqBar2 1.2s ease-in-out infinite 0.1s; }
    .eq-bar-3 { animation: eqBar3 1.5s ease-in-out infinite 0.2s; }
    .eq-bar-4 { animation: eqBar4 1.3s ease-in-out infinite 0.15s; }
    .eq-bar-5 { animation: eqBar5 1.6s ease-in-out infinite 0.3s; }

    /* Waveform line animation */
    @keyframes waveMove {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .waveform-animate {
        animation: waveMove 4s linear infinite;
    }

    /* Login card fade in */
    @keyframes loginFadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .login-card-animate {
        animation: loginFadeIn 0.7s ease-out forwards;
    }

    /* Branding panel fade in */
    @keyframes brandingSlideIn {
        from { opacity: 0; transform: translateX(-30px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .branding-animate {
        animation: brandingSlideIn 0.8s ease-out forwards;
    }

    /* Floating notes */
    @keyframes floatNote {
        0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.3; }
        50% { transform: translateY(-20px) rotate(10deg); opacity: 0.6; }
    }
    .float-note {
        animation: floatNote 5s ease-in-out infinite;
    }
    .float-note-delay { animation-delay: 2s; }
    .float-note-delay2 { animation-delay: 3.5s; }

    /* Particle dots */
    @keyframes particleDrift {
        0%, 100% { opacity: 0.2; transform: translateY(0); }
        50% { opacity: 0.5; transform: translateY(-10px); }
    }
    .particle { animation: particleDrift 4s ease-in-out infinite; }
    .particle-d1 { animation-delay: 0.5s; }
    .particle-d2 { animation-delay: 1s; }
    .particle-d3 { animation-delay: 1.5s; }
    .particle-d4 { animation-delay: 2s; }
    .particle-d5 { animation-delay: 2.5s; }

    /* Input focus glow */
    .input-login:focus {
        border-color: #8B5CF6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15), 0 0 20px rgba(139, 92, 246, 0.1);
    }

    /* Button hover glow */
    .btn-login-primary:hover {
        box-shadow: 0 0 30px rgba(139, 92, 246, 0.4), 0 0 60px rgba(34, 211, 238, 0.2);
    }

    /* Vinyl record spin */
    @keyframes vinylSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .vinyl-spin {
        animation: vinylSpin 12s linear infinite;
    }

    /* Glass card effect */
    .glass-card {
        background: rgba(25, 25, 37, 0.75);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
    }

    /* Gradient text */
    .gradient-text {
        background: linear-gradient(135deg, #8B5CF6, #22D3EE);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>
@endpush

@section('content')
{{-- ═══ ANIMATED BACKGROUND DECORATIONS ═══ --}}
<div class="fixed inset-0 pointer-events-none overflow-hidden" style="z-index:0;">
    {{-- Purple glow left --}}
    <div class="absolute -top-20 -left-20 w-[500px] h-[500px] bg-svara-purple/15 rounded-full blur-[100px] login-glow-purple"></div>
    {{-- Cyan glow right --}}
    <div class="absolute -bottom-20 -right-20 w-[450px] h-[450px] bg-svara-cyan/10 rounded-full blur-[100px] login-glow-cyan"></div>
    {{-- Center subtle glow --}}
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[300px] bg-indigo-900/8 rounded-full blur-[80px]"></div>

    {{-- Subtle particles --}}
    <div class="particle particle-d1 absolute top-[15%] left-[20%] w-1 h-1 bg-svara-purple/40 rounded-full"></div>
    <div class="particle particle-d2 absolute top-[25%] right-[25%] w-1.5 h-1.5 bg-svara-cyan/30 rounded-full"></div>
    <div class="particle particle-d3 absolute top-[60%] left-[15%] w-1 h-1 bg-svara-purple/30 rounded-full"></div>
    <div class="particle particle-d4 absolute top-[45%] right-[18%] w-1 h-1 bg-svara-cyan/25 rounded-full"></div>
    <div class="particle particle-d5 absolute top-[70%] left-[55%] w-1 h-1 bg-svara-purple/20 rounded-full"></div>

    {{-- Floating music notes --}}
    <div class="float-note absolute top-[20%] left-[10%] text-svara-purple/20 text-2xl select-none">♪</div>
    <div class="float-note float-note-delay absolute top-[40%] right-[8%] text-svara-cyan/15 text-3xl select-none">♫</div>
    <div class="float-note float-note-delay2 absolute bottom-[30%] left-[25%] text-svara-purple/15 text-xl select-none">♬</div>

    {{-- Abstract wave lines (SVG) --}}
    <svg class="absolute bottom-0 left-0 w-full h-32 opacity-[0.06]" viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path d="M0,60 C200,20 400,100 600,60 C800,20 1000,100 1200,60 L1200,120 L0,120 Z" fill="url(#waveGrad1)"/>
        <defs>
            <linearGradient id="waveGrad1" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" style="stop-color:#8B5CF6"/>
                <stop offset="100%" style="stop-color:#22D3EE"/>
            </linearGradient>
        </defs>
    </svg>
    <svg class="absolute bottom-0 left-0 w-full h-24 opacity-[0.04]" viewBox="0 0 1200 120" preserveAspectRatio="none">
        <path d="M0,80 C150,40 350,110 550,70 C750,30 950,100 1200,50 L1200,120 L0,120 Z" fill="url(#waveGrad2)"/>
        <defs>
            <linearGradient id="waveGrad2" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" style="stop-color:#22D3EE"/>
                <stop offset="100%" style="stop-color:#8B5CF6"/>
            </linearGradient>
        </defs>
    </svg>
</div>

{{-- ═══ MAIN LOGIN CONTENT ═══ --}}
<div class="relative z-10 flex flex-col lg:flex-row items-center justify-center gap-8 lg:gap-12 min-h-[calc(100vh-220px)] py-6 px-2">

    {{-- ═══ LEFT: BRANDING PANEL ═══ --}}
    <div class="branding-animate hidden lg:flex flex-col items-start max-w-lg flex-shrink-0">

        {{-- Logo large --}}
        <div class="flex items-center gap-4 mb-6">
            <div class="relative">
                {{-- Monogram S waveform SVG --}}
                <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="drop-shadow-[0_0_15px_rgba(139,92,246,0.5)]">
                    <defs>
                        <linearGradient id="logoGradBrand" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#8B5CF6"/>
                            <stop offset="50%" style="stop-color:#6D28D9"/>
                            <stop offset="100%" style="stop-color:#22D3EE"/>
                        </linearGradient>
                    </defs>
                    <circle cx="32" cy="32" r="30" fill="none" stroke="url(#logoGradBrand)" stroke-width="1.5" opacity="0.3"/>
                    {{-- S shaped waveform path --}}
                    <path d="M42 18C42 18 38 14 32 14C24 14 20 19 20 24C20 29 24 31 32 33C40 35 44 37 44 42C44 47 39 50 32 50C25 50 22 46 22 46"
                          stroke="url(#logoGradBrand)" stroke-width="4" stroke-linecap="round" fill="none"/>
                    {{-- Waveform accents --}}
                    <line x1="14" y1="32" x2="18" y2="32" stroke="#22D3EE" stroke-width="2" stroke-linecap="round" opacity="0.6"/>
                    <line x1="46" y1="32" x2="50" y2="32" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" opacity="0.6"/>
                    <line x1="12" y1="27" x2="16" y2="27" stroke="#22D3EE" stroke-width="1.5" stroke-linecap="round" opacity="0.4"/>
                    <line x1="48" y1="37" x2="52" y2="37" stroke="#8B5CF6" stroke-width="1.5" stroke-linecap="round" opacity="0.4"/>
                </svg>
            </div>
            <div>
                <div class="text-3xl font-extrabold tracking-widest text-white">SVARA</div>
                <div class="text-xs tracking-[0.3em] text-svara-cyan uppercase font-semibold">Music Platform</div>
            </div>
        </div>

        {{-- Headline --}}
        <h1 class="text-4xl xl:text-5xl font-extrabold leading-tight mb-4">
            <span class="text-white">Music Beyond</span><br>
            <span class="gradient-text">Boundaries</span>
        </h1>

        {{-- Description --}}
        <p class="text-svara-muted text-sm leading-relaxed mb-6 max-w-md">
            Discover music, explore creativity, and connect through the art of sound.
            Platform musik digital untuk penikmat dan pencipta karya.
        </p>

        {{-- Animated waveform --}}
        <div class="flex items-center gap-3 mb-8">
            <div class="flex items-end gap-1 h-8">
                <div class="eq-bar eq-bar-1 bg-gradient-to-t from-svara-purple to-svara-cyan"></div>
                <div class="eq-bar eq-bar-2 bg-gradient-to-t from-svara-purple to-svara-cyan"></div>
                <div class="eq-bar eq-bar-3 bg-gradient-to-t from-svara-purple to-svara-cyan"></div>
                <div class="eq-bar eq-bar-4 bg-gradient-to-t from-svara-purple to-svara-cyan"></div>
                <div class="eq-bar eq-bar-5 bg-gradient-to-t from-svara-purple to-svara-cyan"></div>
                <div class="eq-bar eq-bar-2 bg-gradient-to-t from-svara-purple to-svara-cyan"></div>
                <div class="eq-bar eq-bar-1 bg-gradient-to-t from-svara-purple to-svara-cyan"></div>
                <div class="eq-bar eq-bar-3 bg-gradient-to-t from-svara-purple to-svara-cyan"></div>
            </div>
            {{-- Horizontal waveform line --}}
            <div class="flex-1 h-[2px] rounded-full overflow-hidden max-w-[200px]">
                <div class="waveform-animate" style="width: 200%;">
                    <svg width="400" height="2" viewBox="0 0 400 20" preserveAspectRatio="none">
                        <path d="M0,10 Q25,2 50,10 Q75,18 100,10 Q125,2 150,10 Q175,18 200,10 Q225,2 250,10 Q275,18 300,10 Q325,2 350,10 Q375,18 400,10"
                              stroke="url(#waveLineGrad)" stroke-width="2" fill="none"/>
                        <defs>
                            <linearGradient id="waveLineGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" style="stop-color:#8B5CF6"/>
                                <stop offset="50%" style="stop-color:#22D3EE"/>
                                <stop offset="100%" style="stop-color:#8B5CF6"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Visual decorations: Vinyl + Headphone --}}
        <div class="relative w-full h-32 mt-2">
            {{-- Vinyl record --}}
            <div class="absolute bottom-0 left-0">
                <svg class="vinyl-spin" width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="opacity:0.3;">
                    <circle cx="50" cy="50" r="48" stroke="#8B5CF6" stroke-width="1" fill="none"/>
                    <circle cx="50" cy="50" r="38" stroke="#6D28D9" stroke-width="0.5" fill="none" opacity="0.5"/>
                    <circle cx="50" cy="50" r="28" stroke="#8B5CF6" stroke-width="0.5" fill="none" opacity="0.4"/>
                    <circle cx="50" cy="50" r="18" stroke="#22D3EE" stroke-width="0.5" fill="none" opacity="0.5"/>
                    <circle cx="50" cy="50" r="6" fill="#22D3EE" opacity="0.3"/>
                    <circle cx="50" cy="50" r="3" fill="#8B5CF6" opacity="0.5"/>
                </svg>
            </div>
            {{-- Headphone icon --}}
            <svg class="absolute bottom-2 left-28 opacity-20" width="80" height="80" viewBox="0 0 80 80" fill="none">
                <path d="M16 44V40C16 26.7 26.7 16 40 16C53.3 16 64 26.7 64 40V44" stroke="url(#hpGrad)" stroke-width="3" stroke-linecap="round"/>
                <rect x="10" y="42" width="12" height="20" rx="4" fill="url(#hpGrad)" opacity="0.4"/>
                <rect x="58" y="42" width="12" height="20" rx="4" fill="url(#hpGrad)" opacity="0.4"/>
                <defs>
                    <linearGradient id="hpGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#8B5CF6"/>
                        <stop offset="100%" style="stop-color:#22D3EE"/>
                    </linearGradient>
                </defs>
            </svg>
            {{-- Equalizer bars decoration --}}
            <div class="absolute bottom-0 right-0 flex items-end gap-1 opacity-20">
                @for($i = 0; $i < 12; $i++)
                <div class="w-1.5 rounded-t bg-gradient-to-t from-svara-purple to-svara-cyan eq-bar eq-bar-{{ ($i % 5) + 1 }}" style="height: {{ rand(8, 32) }}px;"></div>
                @endfor
            </div>
        </div>
    </div>

    {{-- ═══ RIGHT: LOGIN CARD ═══ --}}
    <div class="login-card-animate w-full max-w-md flex-shrink-0">
        <div class="glass-card border border-svara-purple/20 rounded-3xl shadow-2xl shadow-purple-900/20 overflow-hidden relative">

            {{-- Top glow accent --}}
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-48 h-1 bg-gradient-to-r from-transparent via-svara-purple to-transparent"></div>
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 h-16 bg-svara-purple/5 blur-2xl rounded-full"></div>

            {{-- Top gradient bar --}}
            <div class="h-0.5 bg-gradient-to-r from-svara-purple via-indigo-500 to-svara-cyan"></div>

            <div class="p-7 sm:p-8">
                {{-- Logo + title --}}
                <div class="text-center mb-7">
                    {{-- Small logo --}}
                    <div class="flex items-center justify-center gap-2.5 mb-4">
                        <svg width="36" height="36" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="drop-shadow-[0_0_10px_rgba(139,92,246,0.4)]">
                            <defs>
                                <linearGradient id="logoGradCard" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#8B5CF6"/>
                                    <stop offset="50%" style="stop-color:#6D28D9"/>
                                    <stop offset="100%" style="stop-color:#22D3EE"/>
                                </linearGradient>
                            </defs>
                            <circle cx="32" cy="32" r="30" fill="none" stroke="url(#logoGradCard)" stroke-width="1.5" opacity="0.3"/>
                            <path d="M42 18C42 18 38 14 32 14C24 14 20 19 20 24C20 29 24 31 32 33C40 35 44 37 44 42C44 47 39 50 32 50C25 50 22 46 22 46"
                                  stroke="url(#logoGradCard)" stroke-width="4" stroke-linecap="round" fill="none"/>
                            <line x1="14" y1="32" x2="18" y2="32" stroke="#22D3EE" stroke-width="2" stroke-linecap="round" opacity="0.6"/>
                            <line x1="46" y1="32" x2="50" y2="32" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" opacity="0.6"/>
                        </svg>
                        <span class="text-lg font-extrabold tracking-widest text-white">SVARA</span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-white">Selamat Datang Kembali</h1>
                    <p class="text-xs text-svara-muted mt-1.5">Masuk ke akun SVARA Anda</p>
                </div>

                {{-- Login Form --}}
                <form action="{{ route('login') }}" method="POST" class="space-y-4" id="login-form">
                    @csrf

                    {{-- Email Input --}}
                    <div>
                        <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Alamat Email</label>
                        <div class="relative">
                            <i data-lucide="mail" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input type="email" name="email" id="login-email" value="{{ old('email') }}" required autofocus
                                   placeholder="Alamat Email"
                                   class="input-login w-full bg-dark-base/80 text-white text-sm pl-10 pr-4 py-3 rounded-xl border border-dark-border focus:outline-none transition-all duration-300">
                        </div>
                    </div>

                    {{-- Password Input --}}
                    <div>
                        <label class="block text-xs font-semibold text-svara-muted uppercase tracking-wider mb-1.5">Password</label>
                        <div class="relative">
                            <i data-lucide="lock" class="w-4 h-4 text-svara-muted absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                            <input type="password" name="password" id="login-password" required
                                   placeholder="Password"
                                   class="input-login w-full bg-dark-base/80 text-white text-sm pl-10 pr-10 py-3 rounded-xl border border-dark-border focus:outline-none transition-all duration-300">
                            <button type="button" onclick="togglePassword()" id="toggle-pw-btn"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-svara-muted hover:text-white transition-colors">
                                <i id="pw-eye-icon" data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Remember + Forgot --}}
                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center gap-2 cursor-pointer text-svara-muted hover:text-white transition-colors">
                            <input type="checkbox" name="remember" class="rounded bg-dark-base border-dark-border text-svara-purple focus:ring-0 focus:ring-offset-0">
                            <span>Ingat saya</span>
                        </label>
                        {{-- Lupa password link (placeholder, can be enabled later) --}}
                        {{-- <a href="#" class="text-svara-cyan hover:underline font-medium">Lupa password?</a> --}}
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" id="login-submit-btn"
                            class="btn-login-primary w-full bg-gradient-to-r from-svara-purple to-svara-cyan hover:opacity-95 text-white font-bold py-3 rounded-xl shadow-lg shadow-purple-600/30 transition-all duration-300 text-sm mt-2 relative overflow-hidden disabled:opacity-50 disabled:cursor-not-allowed">
                        <span id="login-btn-text">Masuk</span>
                        <span id="login-btn-loading" class="hidden absolute inset-0 flex items-center justify-center">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                        </span>
                    </button>
                </form>

                {{-- Divider --}}
                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-dark-border"></div>
                    </div>
                    <div class="relative flex justify-center text-xs">
                        <span class="px-3 bg-dark-card/50 text-svara-muted backdrop-blur-sm">atau</span>
                    </div>
                </div>

                {{-- Register Section --}}
                <div class="text-center">
                    <p class="text-xs text-svara-muted mb-3 font-medium">Belum memiliki akun?</p>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('pengunjung.register') }}"
                           class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl bg-dark-base/60 hover:bg-dark-hover border border-svara-cyan/25 hover:border-svara-cyan/50 text-svara-cyan text-xs font-semibold transition-all duration-300 group">
                            <i data-lucide="user" class="w-3.5 h-3.5 group-hover:scale-110 transition-transform"></i>
                            <span>Daftar Pengunjung</span>
                        </a>
                        <a href="{{ route('musisi.register') }}"
                           class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl bg-dark-base/60 hover:bg-dark-hover border border-svara-purple/25 hover:border-svara-purple/50 text-svara-purple text-xs font-semibold transition-all duration-300 group">
                            <i data-lucide="music" class="w-3.5 h-3.5 group-hover:scale-110 transition-transform"></i>
                            <span>Daftar Musisi</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══ MOBILE BRANDING (shown only on small screens) ═══ --}}
<div class="lg:hidden text-center mb-4 -mt-2 branding-animate">
    <div class="flex items-center justify-center gap-2 mb-2 opacity-60">
        <div class="flex items-end gap-0.5 h-5">
            <div class="eq-bar eq-bar-1 bg-gradient-to-t from-svara-purple to-svara-cyan w-[2px]"></div>
            <div class="eq-bar eq-bar-2 bg-gradient-to-t from-svara-purple to-svara-cyan w-[2px]"></div>
            <div class="eq-bar eq-bar-3 bg-gradient-to-t from-svara-purple to-svara-cyan w-[2px]"></div>
            <div class="eq-bar eq-bar-4 bg-gradient-to-t from-svara-purple to-svara-cyan w-[2px]"></div>
            <div class="eq-bar eq-bar-5 bg-gradient-to-t from-svara-purple to-svara-cyan w-[2px]"></div>
        </div>
        <span class="text-xs text-svara-muted italic">Music Beyond Boundaries</span>
        <div class="flex items-end gap-0.5 h-5">
            <div class="eq-bar eq-bar-5 bg-gradient-to-t from-svara-purple to-svara-cyan w-[2px]"></div>
            <div class="eq-bar eq-bar-4 bg-gradient-to-t from-svara-purple to-svara-cyan w-[2px]"></div>
            <div class="eq-bar eq-bar-3 bg-gradient-to-t from-svara-purple to-svara-cyan w-[2px]"></div>
            <div class="eq-bar eq-bar-2 bg-gradient-to-t from-svara-purple to-svara-cyan w-[2px]"></div>
            <div class="eq-bar eq-bar-1 bg-gradient-to-t from-svara-purple to-svara-cyan w-[2px]"></div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Toggle password visibility
    function togglePassword() {
        const pwInput = document.getElementById('login-password');
        const eyeIcon = document.getElementById('pw-eye-icon');
        if (pwInput.type === 'password') {
            pwInput.type = 'text';
            eyeIcon.setAttribute('data-lucide', 'eye-off');
        } else {
            pwInput.type = 'password';
            eyeIcon.setAttribute('data-lucide', 'eye');
        }
        lucide.createIcons();
    }

    // Form submit loading state
    document.getElementById('login-form').addEventListener('submit', function(e) {
        const btn = document.getElementById('login-submit-btn');
        const btnText = document.getElementById('login-btn-text');
        const btnLoading = document.getElementById('login-btn-loading');

        btn.disabled = true;
        btnText.classList.add('invisible');
        btnLoading.classList.remove('hidden');
        btnLoading.classList.add('flex');
    });
</script>
@endpush
