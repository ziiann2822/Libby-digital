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

        // Validasi data
        $request->validate([
            'name' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'nomor_telepon' => 'nullable|string|max:15',
            'role' => 'required|string|in:admin,petugas,user',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update data user
        $user->name = $request->name;
        $user->alamat = $request->alamat;
        $user->nomor_telepon = $request->nomor_telepon;
        $user->role = $request->role;

        // --- PENAMBAHAN LOGIKA HAPUS FOTO ---
        // Cek jika user ingin menghapus foto
        if ($request->has('remove_foto_profil')) {
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $user->foto_profil = null;
        }

        // Proses upload foto profil baru (jika ada)
        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama jika ada (sebagai backup jika user lupa centang 'hapus')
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