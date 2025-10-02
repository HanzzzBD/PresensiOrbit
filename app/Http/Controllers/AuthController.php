<?php

namespace App\Http\Controllers;

use App\Models\siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{
    public function proseslogin(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');

        // Log remember me status for debugging
        Log::info('Login attempt', [
            'email' => $request->email,
            'remember' => $remember
        ]);

        // Check email existence first for granular error
        $user = siswa::where('email', $request->email)->first();
        if (!$user) {
            return Redirect::back()
                ->withErrors(['email' => 'Email tidak terdaftar'])
                ->withInput($request->except('password'));
        }

        // If email exists, check password
        if (!Hash::check($request->password, $user->password)) {
            return Redirect::back()
                ->withErrors(['password' => 'Password salah'])
                ->withInput($request->except('password'));
        }

        // Both valid → attempt login to respect remember, guards, etc.
        if (Auth::guard('siswa')->attempt(['email' => $request->email, 'password' => $request->password], $remember)) {
            // Log successful login with remember token info
            $user = Auth::guard('siswa')->user();
            Log::info('Login successful', [
                'email' => $user->email,
                'remember' => $remember,
                'remember_token' => $remember ? 'set' : 'not_set'
            ]);
            
            return redirect('/dashboard');
        }

        // Fallback (should rarely happen)
        return Redirect::back()
            ->with(['warning' => 'Gagal masuk. Silakan coba lagi.'])
            ->withInput($request->except('password'));
    }
    public function proseslogout(){
        if(Auth::guard('siswa')->check()){
            Auth::guard('siswa')->logout();
            return redirect('/');
        }
    }
}
