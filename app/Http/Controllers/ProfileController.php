<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\siswa;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        /** @var \App\Models\siswa $user */
        $user = Auth::guard('siswa')->user();
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        /** @var \App\Models\siswa $user */
        $user = Auth::guard('siswa')->user();
        
        // Validasi input
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'divisi' => 'nullable|in:RPL,TKJ,MM',
            'no_hp' => 'required|string|max:15',
            'gender' => 'nullable|in:L,P',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'remove_avatar' => 'nullable|boolean',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'kelas.required' => 'Kelas wajib diisi',
            'divisi.in' => 'Divisi harus salah satu dari: RPL, TKJ, MM',
            'no_hp.required' => 'Nomor HP wajib diisi',
            'gender.in' => 'Gender harus Laki laki atau Perempuan',
            'avatar.image' => 'File foto harus berupa gambar',
            'avatar.mimes' => 'Format yang didukung: jpeg, png, jpg, webp',
            'avatar.max' => 'Ukuran foto maksimal 10MB',
        ]);

        // Update data user
        $updateData = [
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'divisi' => $request->divisi,
            'no_hp' => $request->no_hp,
            'gender' => $request->gender,
        ];

        // Handle avatar upload if provided
        if ($request->hasFile('avatar')) {
            // delete old avatar if exists and it's not a default avatar
            if (!empty($user->avatar) && $this->isNotDefaultAvatar($user->avatar) && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $path = $request->file('avatar')->store('avatars', 'public');
            $updateData['avatar'] = $path;
        }

        // Handle remove avatar (only if no new file uploaded)
        if (!$request->hasFile('avatar') && $request->boolean('remove_avatar')) {
            // Only delete if it's not a default avatar
            if (!empty($user->avatar) && $this->isNotDefaultAvatar($user->avatar) && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $updateData['avatar'] = null;
        }

        // Use fill + save to avoid issues with typed analyzers and ensure events fire
        foreach ($updateData as $key => $value) {
            $user->{$key} = $value;
        }
        $user->save();

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Check if the avatar is not a default avatar
     */
    private function isNotDefaultAvatar($avatar)
    {
        // Default avatars are stored in assets/img/ not in storage
        // If avatar contains 'assets/img/' it's a default avatar
        return !str_contains($avatar, 'assets/img/');
    }
} 