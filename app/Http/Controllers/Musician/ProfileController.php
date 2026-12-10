<?php

namespace App\Http\Controllers\Musician;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function edit()
    {
        $user    = Auth::guard('musisi')->user();
        $profile = $user;
        return view('musician.profile', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'stage_name'     => 'nullable|string|max:100',
            'bio'            => 'nullable|string|max:1000',
            'contact_number' => 'nullable|string|max:50',
            'social_links'   => 'nullable|string|max:500',
            'location'       => 'nullable|string|max:255',
            'avatar'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        /** @var \App\Models\Musisi $musisi */
        $musisi = Auth::guard('musisi')->user();

        $stageName = $validated['stage_name'] ?? $musisi->stage_name ?? $validated['name'];

        $data = [
            'name'           => $validated['name'],
            'stage_name'     => $stageName,
            'bio'            => $validated['bio'] ?? $musisi->bio,
            'contact_number' => $validated['contact_number'] ?? $musisi->contact_number,
            'social_links'   => $validated['social_links'] ?? $musisi->social_links,
            'location'       => $validated['location'] ?? $musisi->location,
        ];

        if ($request->hasFile('avatar')) {
            if ($musisi->avatar) {
                Storage::disk('public')->delete($musisi->avatar);
            }
            $file = $request->file('avatar');
            $name = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $data['avatar'] = $file->storeAs('avatars', $name, 'public');
        }

        $musisi->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
