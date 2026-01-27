<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // tampilkan form register
    public function index()
    {
        return view('auth.register');
    }

    // simpan data user
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:100',
            'email'         => 'required|email|unique:users,email',
            'alamat'        => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:15',
            'password'      => 'required|min:6|confirmed'
        ]);

        User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'alamat'        => $request->alamat,
            'nomor_telepon' => $request->nomor_telepon,
            'password'      => Hash::make($request->password),
            'role'          => 'user'
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil, silakan login');
    }
}