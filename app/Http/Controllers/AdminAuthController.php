<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Admin;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('username', 'password');
        $remember = $request->boolean('remember');

        // Log admin login attempt
        Log::info('Admin login attempt', [
            'username' => $request->username,
            'remember' => $remember
        ]);

        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            $admin = Auth::guard('admin')->user();
            
            if (!$admin->is_active) {
                Auth::guard('admin')->logout();
                return back()->withErrors(['username' => 'Akun admin telah dinonaktifkan']);
            }

            // Log successful admin login
            Log::info('Admin login successful', [
                'username' => $admin->username,
                'remember' => $remember,
                'remember_token' => $remember ? 'set' : 'not_set'
            ]);

            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->withInput($request->only('username'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/admin/login');
    }

    public function dashboard()
    {
        $admin = Auth::guard('admin')->user();
        
        // Get statistics for admin dashboard
        $totalSiswa = \App\Models\siswa::count();
        $todayAttendance = \App\Models\Presensi::whereDate('date', today())->count();
        $status = \App\Models\PresensiStatus::first();
        $location = \App\Models\Location::first();

        return view('admin.dashboard', compact('admin', 'totalSiswa', 'todayAttendance', 'status', 'location'));
    }
}
