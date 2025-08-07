<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\siswa;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::guard('siswa')->user();
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::guard('siswa')->user();
        
        // Validasi input
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'no_hp' => 'required|string|max:15',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'kelas.required' => 'Kelas wajib diisi',
            'no_hp.required' => 'Nomor HP wajib diisi',
        ]);

        // Update data user
        $user->update([
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui!');
    }
} 