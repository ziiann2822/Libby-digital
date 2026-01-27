<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PetugasProfileController extends Controller
{
    /**
     * Menampilkan halaman profil petugas.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();
        return view('petugas.profile', compact('user'));
    }

    /**
     * Memperbarui data profil petugas.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi data (role tetap divalidasi agar tidak error, tapi tidak akan dipakai)
        $request->validate([
            'name' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'nomor_telepon' => 'nullable|string|max:15',
            'role' => 'sometimes|string|in:admin,petugas,user', // menggunakan 'sometimes' agar tidak wajib
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update data user (KECUALI ROLE)
        $user->name = $request->name;
        $user->alamat = $request->alamat;
        $user->nomor_telepon = $request->nomor_telepon;
        // BARIS ROLE DIHAPUS, JADI AMAN
        // $user->role = $request->role; 

        // --- LOGIKA UNTUK FOTO PROFIL ---
        
        // 1. Hapus foto jika checkbox 'Hapus foto' dicentang
        if ($request->has('remove_foto_profil')) {
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $user->foto_profil = null;
        }

        // 2. Upload foto baru jika ada file yang dipilih
        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama jika ada (sebagai backup)
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            // Simpan foto baru
            $fotoPath = $request->file('foto_profil')->store('profiles', 'public');
            $user->foto_profil = $fotoPath;
        }

        $user->save();

        return redirect()->route('petugas.profile.index')->with('success', 'Profil berhasil diperbarui!');
    }
}