<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request; // PASTIKAN INI ADALAH Illuminate\Http\Request

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Override method authenticated
     */
    protected function authenticated(Request $request, $user)
    {
        // Menggunakan Spatie, kita gunakan method hasRole()
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('kasir')) {
            return redirect()->route('kasir.dashboard');
        }

        return redirect('/home');
    }
    public function logout(Request $request)
    {
        // 1. Jalankan proses pembersihan session bawaan Laravel
        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 2. Cek apakah logout di-trigger dari dalam aplikasi PWA (standalone)
            return redirect()->route('login'); // Jika dari PWA, lempar balik ke halaman login biar rapi
      

        // 3. Jika dari browser biasa, lempar ke Company Profile (Landing Page)
        // return redirect('/');
    }
}