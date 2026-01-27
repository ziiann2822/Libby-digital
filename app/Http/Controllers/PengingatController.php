<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Peminjaman;
use App\Models\Pengingat;

class PengingatController extends Controller
{
    /**
     * PETUGAS KIRIM PENGINGAT KE USER
     */
    public function kirim(Request $request, $peminjamanId): RedirectResponse
    {
        $request->validate([
            'pesan' => 'required|string'
        ]);

        $peminjaman = Peminjaman::findOrFail($peminjamanId);

        Pengingat::create([
            'peminjaman_id' => $peminjaman->id,
            'user_id'       => $peminjaman->user_id,
            'pesan'         => $request->pesan,
        ]);

        return back()->with('success', 'Pengingat berhasil dikirim ke user');
    }

    /**
     * USER MELIHAT PENGINGAT
     */
    public function userPengingat(): View
    {
        $pengingat = Pengingat::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.pengingat', compact('pengingat'));
    }
}
