<?php

namespace App\Http\Controllers;

use App\Models\siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        $isAdmin = auth()->guard('admin')->check();
        return view('auth.register', compact('isAdmin'));
    }

    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email|unique:siswa,email',
            'nama_lengkap' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'divisi' => 'nullable|in:RPL,TKJ,MM',
            'no_hp' => 'required|string|max:15',
            'gender' => 'nullable|in:L,P',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'kelas.required' => 'Kelas wajib diisi',
            'divisi.in' => 'Divisi harus salah satu dari: RPL, TKJ, MM',
            'no_hp.required' => 'Nomor HP wajib diisi',
            'gender.in' => 'Gender harus L atau P',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        // Buat user baru
        siswa::create([
            'email' => $request->email,
            'nama_lengkap' => $request->nama_lengkap,
            'kelas' => $request->kelas,
            'divisi' => $request->divisi,
            'no_hp' => $request->no_hp,
            'gender' => $request->gender,
            'password' => Hash::make($request->password),
            'remember_token' => '',
        ]);

        // Redirect berdasarkan siapa yang melakukan register
        if (auth()->guard('admin')->check()) {
            // Jika yang register adalah admin, redirect ke dashboard admin
            return redirect()->route('admin.dashboard')->with(['success' => 'Siswa berhasil ditambahkan!']);
        } else {
            // Jika yang register adalah siswa, redirect ke halaman login
            return redirect('/')->with(['success' => 'Registrasi berhasil! Silakan login dengan akun Anda.']);
        }
    }
}
