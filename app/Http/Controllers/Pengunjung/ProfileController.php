<?php

namespace App\Http\Controllers\Pengunjung;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $totalRatings = $user->ratings()->count();
        $totalComments = $user->comments()->count();

        return view('pengunjung.profile', compact('user', 'totalRatings', 'totalComments'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('pendengar', 'username')->ignore($user->pendengar_id, 'pendengar_id'),
            ],
            'avatar'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda strip, dan underscore.',
            'username.unique'     => 'Username tersebut sudah digunakan oleh akun lain.',
            'avatar.image'        => 'File foto harus berupa gambar valid (JPG, JPEG, PNG, WebP).',
            'avatar.max'          => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $user->name = $validated['name'];
        $user->username = strtolower($validated['username']);
        $user->save();

        return redirect()->route('pengunjung.profil')
            ->with('success', 'Profil Anda berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password'         => 'required|string|min:8|confirmed',
        ], [
            'current_password.current_password' => 'Kata sandi saat ini yang Anda masukkan salah.',
            'password.min'                     => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed'               => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('pengunjung.profil')
            ->with('success', 'Kata sandi akun Anda berhasil diperbarui!');
    }
}
