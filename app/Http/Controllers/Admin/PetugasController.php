<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $petugas = User::where('role', 'petugas')->get();
        return view('admin.petugas', compact('petugas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'alamat' => 'required|string|max:255', // Validasi untuk alamat
            'nomor_telepon' => 'required|string|max:15', // Validasi untuk nomor telepon
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas',
            'alamat' => $request->alamat, // Tambahkan alamat
            'nomor_telepon' => $request->nomor_telepon, // Tambahkan nomor telepon
        ]);

        return redirect()->back()->with('success', 'Petugas berhasil ditambahkan');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $petugas = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $id,
            'alamat' => 'required|string|max:255', // Validasi untuk alamat
            'nomor_telepon' => 'required|string|max:15', // Validasi untuk nomor telepon
        ]);

        $petugas->name = $request->name;
        $petugas->email = $request->email;
        $petugas->alamat = $request->alamat; // Update alamat
        $petugas->nomor_telepon = $request->nomor_telepon; // Update nomor telepon

        if ($request->filled('password')) { // Menggunakan filled() untuk memeriksa apakah password ada dan tidak kosong
            $petugas->password = Hash::make($request->password);
        }

        $petugas->save();

        return redirect()->back()->with('success', 'Petugas berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Petugas berhasil dihapus');
    }
}