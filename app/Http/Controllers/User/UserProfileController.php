<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class UserProfileController extends Controller
{
    /**
     * Menampilkan halaman profil user.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil data user yang sedang login
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    /**
     * Memperbarui data profil user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi data
        $request->validate([
            'name' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'nomor_telepon' => 'nullable|string|max:15',
            'role' => 'sometimes|string|in:admin,petugas,user', // Tetap divalidasi, tapi tidak akan dipakai
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update data user (KECUALI EMAIL & ROLE)
        $user->name = $request->name;
        $user->alamat = $request->alamat;
        $user->nomor_telepon = $request->nomor_telepon;
        // Role tidak diubah untuk keamanan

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
            // Hapus foto lama jika ada
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            // Simpan foto baru
            $fotoPath = $request->file('foto_profil')->store('profiles', 'public');
            $user->foto_profil = $fotoPath;
        }

        $user->save();

        return redirect()->route('user.profile.index')->with('success', 'Profil berhasil diperbarui!');
    }
}