<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    public function showLoginForm(Request $request, ?string $role = null)
    {
        if (Auth::guard('admin')->check() || Auth::guard('musisi')->check() || Auth::guard('pendengar')->check()) {
            return $this->redirectAfterLogin();
        }

        // Unified login — no role targeting needed
        return view('auth.login');
    }

    public function login(Request $request, ?string $role = null)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $key = 'login.' . Str::lower($request->email) . '.' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        foreach (['admin', 'musisi', 'pendengar'] as $guard) {
            if (Auth::guard($guard)->attempt($credentials, $remember)) {
                RateLimiter::clear($key);
                $request->session()->regenerate();
                Auth::shouldUse($guard);

                return $this->redirectAfterLogin($guard);
            }
        }

        RateLimiter::hit($key, 60);

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        foreach (['admin', 'musisi', 'pendengar'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Berhasil keluar dari akun.');
    }

    public function redirectAfterLogin(?string $guard = null)
    {
        if ($guard === 'admin' || Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        if ($guard === 'musisi' || Auth::guard('musisi')->check()) {
            return redirect()->route('musician.dashboard');
        }
        return redirect()->route('pengunjung.profil');
    }
}
