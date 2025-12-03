<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class ProfileController 
{
    public function index()
    {
        $user = Auth::user();

        // Ambil history akses materi
        $history = $user->accessedMaterials()
            ->orderBy('user_material_access.created_at', 'desc')
            ->get();

        return view('user.profile.index', compact('user', 'history'));
    }

    // Halaman profil (jangan hilangkan history!)
    public function edit(Request $request)
    {
        $user = $request->user();
        
        $history = $user->accessedMaterials()
            ->orderBy('user_material_access.created_at', 'desc')
            ->get();

        return view('user.profile.index', compact('user', 'history'));
    }

    // Update profil
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'bio'      => ['nullable','string','max:255'],
            'username' => ['required','string','max:255', Rule::unique('users','username')->ignore($user->id)],
            'email'    => ['required','email','max:255', Rule::unique('users','email')->ignore($user->id)],
            'password' => ['nullable','string','min:6'],
            'avatar'   => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        // Upload avatar
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->bio      = $validated['bio']      ?? $user->bio;
        $user->username = $validated['username'];
        $user->email    = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // Hapus foto profil
    public function destroy(Request $request)
    {
        $user = $request->user();

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->avatar = null;
        $user->save();

        return back()->with('success', 'Foto profil dihapus.');
    }
}
