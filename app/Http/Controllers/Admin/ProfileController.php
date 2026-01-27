<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil
     */
    public function show()
    {
        $user = Auth::user();
        return view('admin.profil', compact('user'));
    }

    /**
     * Update profil user
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // ✅ VALIDASI
        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|max:255|unique:users,email,' . $user->id,
            'alamat'          => 'nullable|string|max:255',
            'nomor_telepon'   => 'nullable|string|max:20',
            'foto_profil'     => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // ==============================
        // 🗑️ HAPUS FOTO (PRIORITAS)
        // ==============================
        if ($request->filled('remove_foto_profil')) {
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $user->foto_profil = null;
        }

        // ==============================
        // 📸 UPLOAD FOTO BARU
        // ==============================
        elseif ($request->hasFile('foto_profil')) {
            // Hapus foto lama
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            $path = $request->file('foto_profil')->store('profile_pictures', 'public');
            $user->foto_profil = $path;
        }

        // ==============================
        // ✏️ UPDATE DATA PROFIL
        // ==============================
        $user->fill([
            'name'          => $request->name,
            'email'         => $request->email,
            'alamat'        => $request->alamat,
            'nomor_telepon' => $request->nomor_telepon,
        ]);

        // ✅ SIMPAN SEKALI SAJA
        $user->save();

        return redirect()
            ->route('admin.profile.show')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
