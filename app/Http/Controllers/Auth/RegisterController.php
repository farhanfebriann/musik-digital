<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Musisi;
use App\Models\Pendengar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RegisterController extends Controller
{
    public function showRegistrationForm(Request $request, ?string $role = null)
    {
        if (Auth::guard('admin')->check() || Auth::guard('musisi')->check() || Auth::guard('pendengar')->check()) {
            return redirect('/');
        }

        $activeRole = 'pengunjung';
        if ($role === 'musisi' || $request->is('musisi/register') || $request->query('role') === 'musisi') {
            $activeRole = 'musisi';
        }

        return view('auth.register', compact('activeRole'));
    }

    public function registerPengunjung(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'username'       => 'required|string|max:50|alpha_dash|unique:pendengar,username',
            'email'          => 'required|string|email|max:255|unique:pendengar,email',
            'password'       => 'required|string|min:8|confirmed',
            'avatar'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'terms_accepted' => 'required|accepted',
        ], [
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda strip, dan underscore.',
            'terms_accepted.required' => 'Anda harus menyetujui syarat dan ketentuan platform.',
            'terms_accepted.accepted' => 'Anda harus menyetujui syarat dan ketentuan platform.',
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
            'avatar.image' => 'File avatar harus berupa gambar (JPG, JPEG, PNG, atau WebP).',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        try {
            $pendengar = Pendengar::create([
                'name'     => $validated['name'],
                'username' => strtolower($validated['username']),
                'email'    => $validated['email'],
                'password' => $validated['password'],
                'avatar'   => $avatarPath,
            ]);

            Auth::guard('pendengar')->login($pendengar);
        } catch (\Exception $e) {
            if ($avatarPath) {
                Storage::disk('public')->delete($avatarPath);
            }
            return back()->withErrors(['email' => 'Gagal mendaftar: ' . $e->getMessage()])->withInput();
        }

        return redirect()->route('pengunjung.profil')
            ->with('success', 'Selamat datang di SVARA! Akun Pendengar Anda telah berhasil dibuat.');
    }

    public function registerMusisi(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'stage_name'     => 'required|string|max:100',
            'username'       => 'required|string|max:50|alpha_dash|unique:musisi,username',
            'email'          => 'required|string|email|max:255|unique:musisi,email',
            'password'       => 'required|string|min:8|confirmed',
            'avatar'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'terms_accepted' => 'required|accepted',
            'bio'            => 'nullable|string|max:1000',
            'location'       => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:50',
            'social_links'   => 'nullable|string|max:500',
        ], [
            'stage_name.required' => 'Nama panggung / artis wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda strip, dan underscore.',
            'terms_accepted.required' => 'Anda harus menyetujui syarat dan ketentuan platform.',
            'terms_accepted.accepted' => 'Anda harus menyetujui syarat dan ketentuan platform.',
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
            'avatar.image' => 'File avatar harus berupa gambar (JPG, JPEG, PNG, atau WebP).',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        try {
            $musisi = Musisi::create([
                'name'           => $validated['name'],
                'stage_name'     => $validated['stage_name'],
                'username'       => strtolower($validated['username']),
                'email'          => $validated['email'],
                'password'       => $validated['password'],
                'avatar'         => $avatarPath,
                'bio'            => $validated['bio'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
                'social_links'   => $validated['social_links'] ?? null,
                'location'       => $validated['location'] ?? null,
            ]);

            Auth::guard('musisi')->login($musisi);
        } catch (\Exception $e) {
            if ($avatarPath) {
                Storage::disk('public')->delete($avatarPath);
            }
            return back()->withErrors(['email' => 'Gagal mendaftar akun musisi: ' . $e->getMessage()])->withInput();
        }

        return redirect()->route('musician.dashboard')
            ->with('success', 'Selamat datang di Studio SVARA! Akun Musisi Anda berhasil dibuat.');
    }

    public function register(Request $request)
    {
        $role = $request->input('account_type', 'pengunjung');
        if ($role === 'musisi') {
            return $this->registerMusisi($request);
        }
        return $this->registerPengunjung($request);
    }
}
