<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Tampilkan semua data user (role = user)
     */
    public function index()
    {
        $users = User::where('role', 'user')->orderBy('id', 'desc')->get();
        return view('admin.user', compact('users'));
    }

    /**
     * Blokir user
     */
    public function block($id)
    {
        $user = User::findOrFail($id);

        // Proteksi: admin tidak boleh diblokir
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Admin tidak bisa diblokir');
        }

        $user->is_active = 0;
        $user->save();

        return redirect()->back()->with('success', 'User berhasil diblokir');
    }

    /**
     * Buka blokir user
     */
    public function unblock($id)
    {
        $user = User::findOrFail($id);

        $user->is_active = 1;
        $user->save();

        return redirect()->back()->with('success', 'User berhasil dibuka');
    }

    /**
     * Hapus user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Proteksi: admin tidak boleh dihapus
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Admin tidak bisa dihapus');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus');
    }
}
