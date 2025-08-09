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
        $remember = $request->boolean('remember');
        if(Auth::guard('siswa')->attempt(['email' => $request->email, 'password' => $request->password], $remember)) {
            return redirect('/dashboard');
        }
        else{
            return redirect('/')->with(['warning'=>'Email atau password yang Anda masukkan salah. Silakan coba lagi.']);
        }
    }
    public function proseslogout(){
        if(Auth::guard('siswa')->check()){
            Auth::guard('siswa')->logout();
            return redirect('/');
        }
    }
}
