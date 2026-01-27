<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // tampilkan halaman login
    public function login()
    {
        return view('auth.login');
    }

    // proses login
    public function authenticate(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {

            // 👉 CEK AKUN DIBLOKIR
            if (Auth::user()->is_active == 0) {
                Auth::logout(); // paksa logout
                return back()->with('error', 'Akun anda diblokir oleh admin');
            }

            $request->session()->regenerate();

            $role = Auth::user()->role;

            // redirect berdasarkan role (TIDAK DIUBAH)
            if ($role === 'admin') {
                return redirect()->route('admin.home');
            } elseif ($role === 'petugas') {
                return redirect()->route('petugas.home');
            } else {
                return redirect()->route('user.home');
            }
        }

        return back()->with('error', 'Email atau password salah');
    }

    // logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
