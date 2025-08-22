<?php

namespace App\Http\Controllers;

use App\Models\siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class AuthController extends Controller
{
    public function proseslogin(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');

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
