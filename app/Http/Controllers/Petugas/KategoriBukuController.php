<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class KategoriBukuController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN KATEGORI BUKU
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        // Mengambil semua kategori buku dengan data rating terkait
        $categories = Category::leftJoin('ratings', 'categories.id', '=', 'ratings.category_id')
            ->select(
                'categories.id',
                'categories.name',
                'categories.deskripsi',
                'categories.penulis',
                'categories.stok',
                'categories.foto',
                // Menghitung rata-rata rating
                DB::raw('AVG(ratings.rating) as avg_rating'),
                // Menghitung total jumlah rating
                DB::raw('COUNT(ratings.id) as total_rating')
            )
            ->groupBy(
                'categories.id',
                'categories.name',
                'categories.deskripsi',
                'categories.penulis',
                'categories.stok',
                'categories.foto'
            )
            ->get();

        return view('petugas.kategori_buku', compact('categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL BUKU (VIEW ONLY)
    |--------------------------------------------------------------------------
    */
    public function detail($id)
    {
        // Ambil data buku
        $buku = Category::findOrFail($id);

        // Ambil semua ulasan beserta nama pengguna DAN rating yang mereka berikan untuk buku ini
        $ulasan = DB::table('ulasan')
            ->join('users', 'ulasan.user_id', '=', 'users.id')
            // Join ke tabel ratings untuk mengambil rating dari penulis ulasan
            ->leftJoin('ratings', function ($join) {
                $join->on('ratings.user_id', '=', 'ulasan.user_id')
                     ->on('ratings.category_id', '=', 'ulasan.category_id');
            })
            ->where('ulasan.category_id', $id)
            ->select(
                'users.name', 
                'ulasan.isi_ulasan', 
                'ulasan.created_at',
                'ratings.rating as user_review_rating' // Pilih rating dan beri alias baru
            )
            ->latest()
            ->get();

        // Hitung rating rata-rata
        $avgRating = DB::table('ratings')
            ->where('category_id', $id)
            ->avg('rating');

        // Hitung total jumlah rating
        $totalRating = DB::table('ratings')
            ->where('category_id', $id)
            ->count();

        // Kembalikan view detail buku untuk petugas (view only)
        return view('petugas.detail_buku', compact('buku', 'ulasan', 'avgRating', 'totalRating'));
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT SEMUA PEMINJAMAN USER
    |--------------------------------------------------------------------------
    */
    public function riwayat()
    {
        $peminjaman = Peminjaman::with(['user', 'category'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('petugas.riwayat_peminjaman', compact('peminjaman'));
    }

    /*
    |--------------------------------------------------------------------------
    | SETUJUI PEMINJAMAN
    |--------------------------------------------------------------------------
    */
    public function setujui($id)
    {
        DB::transaction(function () use ($id) {
            $peminjaman = Peminjaman::findOrFail($id);

            // hanya bisa disetujui jika masih menunggu
            if ($peminjaman->status !== 'menunggu') {
                return;
            }

            $buku = Category::findOrFail($peminjaman->category_id);

            // cek stok
            if ($buku->stok < $peminjaman->jumlah) {
                abort(400, 'Stok buku tidak mencukupi');
            }

            // kurangi stok
            $buku->stok -= $peminjaman->jumlah;
            $buku->save();

            // update status
            $peminjaman->status = 'dipinjam';
            $peminjaman->save();
        });

        return back()->with('success', 'Peminjaman disetujui');
    }

    /*
    |--------------------------------------------------------------------------
    | TOLAK PEMINJAMAN
    |--------------------------------------------------------------------------
    */
    public function tolak($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->status = 'ditolak';
        $peminjaman->save();

        return back()->with('error', 'Peminjaman ditolak');
    }

    /*
    |--------------------------------------------------------------------------
    | TERIMA PENGEMBALIAN
    |--------------------------------------------------------------------------
    */
    public function terimaPengembalian($id)
    {
        DB::transaction(function () use ($id) {
            $peminjaman = Peminjaman::findOrFail($id);
            $buku = Category::findOrFail($peminjaman->category_id);

            // kembalikan stok
            $buku->stok += $peminjaman->jumlah;
            $buku->save();

            // update status
            $peminjaman->status = 'dikembalikan';
            $peminjaman->save();
        });

        return back()->with('success', 'Pengembalian diterima');
    }

    /*
    |--------------------------------------------------------------------------
    | TOLAK PENGEMBALIAN
    |--------------------------------------------------------------------------
    */
    public function tolakPengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->status = 'dipinjam';
        $peminjaman->save();

        return back()->with('error', 'Pengembalian ditolak');
    }
}