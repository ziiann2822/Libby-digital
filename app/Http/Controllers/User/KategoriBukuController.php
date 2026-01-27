<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class KategoriBukuController extends Controller
{
    /**
     * Menampilkan halaman daftar/kategori buku untuk user.
     * Menghitung dan menampilkan rating rata-rata serta jumlah total rating untuk setiap buku.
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

        // Mengembalikan view dengan data kategori
        return view('user.kategori_buku', compact('categories'));
    }

    /**
     * Menampilkan halaman detail buku yang lengkap.
     * Halaman ini berisi form untuk peminjaman, rating, dan ulasan.
     */
    public function detail($id)
    {
        // Ambil data buku
        $buku = Category::findOrFail($id);

        // --- PERUBAHAN DIMULAI DI SINI ---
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
        // --- PERUBAHAN SELESAI DI SINI ---

        // Hitung rating rata-rata
        $avgRating = DB::table('ratings')
            ->where('category_id', $id)
            ->avg('rating');

        // Hitung total jumlah rating
        $totalRating = DB::table('ratings')
            ->where('category_id', $id)
            ->count();

        // Ambil rating yang diberikan user yang sedang login (jika ada)
        $userRating = null;
        if (Auth::check()) {
            $userRating = DB::table('ratings')
                ->where('category_id', $id)
                ->where('user_id', Auth::id())
                ->value('rating');
        }

        // Kembalikan view detail buku, bukan JSON
        return view('user.detail_buku', compact('buku', 'ulasan', 'avgRating', 'totalRating', 'userRating'));
    }

    /**
     * Menangani permintaan peminjaman buku dari user.
     * Setelah berhasil, redirect kembali ke halaman detail buku.
     */
    public function pinjam(Request $request, $id)
    {
        // Validasi input dari form
        $request->validate([
            'tanggal_kembali' => 'required|date|after:today',
            'jumlah'          => 'required|integer|min:1'
        ]);

        // Mencari data buku berdasarkan ID
        $buku = Category::findOrFail($id);

        // Memeriksa apakah stok mencukupi
        if ($buku->stok < $request->jumlah) {
            // Jika tidak, kembalikan dengan pesan error
            return back()->with('error', 'Stok buku tidak mencukupi.');
        }

        // Jika stok cukup, simpan data peminjaman ke database
        DB::table('peminjaman')->insert([
            'user_id'         => Auth::id(),
            'category_id'     => $id,
            'jumlah'          => $request->jumlah,
            'tanggal_pinjam'  => now()->toDateString(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'status'          => 'menunggu', // Status awal
            'created_at'      => now(),
            'updated_at'      => now()
        ]);

        // Redirect kembali ke halaman detail buku dengan pesan sukses
        return redirect()->route('user.detail-buku', ['id' => $id])
            ->with('success', 'Permintaan peminjaman berhasil dikirim!');
    }

    /**
     * Menampilkan halaman riwayat peminjaman user.
     */
    public function riwayat()
    {
        $user = Auth::user();

        // Mengambil semua data peminjaman milik user yang sedang login
        $riwayat = DB::table('peminjaman')
            ->join('categories', 'peminjaman.category_id', '=', 'categories.id')
            ->where('peminjaman.user_id', $user->id)
            ->select(
                'peminjaman.id',
                'categories.id as category_id',
                'categories.name as nama_buku',
                'peminjaman.jumlah',
                'peminjaman.tanggal_pinjam',
                'peminjaman.tanggal_kembali',
                'peminjaman.status'
            )
            ->orderByDesc('peminjaman.created_at')
            ->get();

        return view('user.riwayat_peminjaman', compact('riwayat'));
    }

    /**
     * Menangani pengajuan pengembalian buku dari halaman riwayat.
     */
    public function ajukanPengembalian($id)
    {
        // Update status peminjaman menjadi 'pengembalian'
        DB::table('peminjaman')
            ->where('id', $id)
            ->where('user_id', Auth::id()) // Pastikan hanya pemilik yang bisa mengajukan
            ->where('status', 'dipinjam')   // Pastikan statusnya sedang dipinjam
            ->update([
                'status'     => 'pengembalian',
                'updated_at' => now()
            ]);

        // Redirect kembali dengan pesan sukses
        return back()->with('success', 'Pengajuan pengembalian berhasil dikirim.');
    }

    /**
     * Menyimpan rating buku dari user.
     * Setelah berhasil, redirect kembali ke halaman detail buku.
     */
    public function rating(Request $request, $categoryId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5'
        ]);

        // Simpan atau update rating user
        DB::table('ratings')->updateOrInsert(
            [
                'user_id'     => Auth::id(),
                'category_id' => $categoryId
            ],
            [
                'rating'     => $request->rating,
                'updated_at' => now(),
                'created_at' => now() // Diatur juga saat insert
            ]
        );

        // Redirect kembali ke halaman detail buku dengan pesan sukses
        return redirect()->route('user.detail-buku', ['id' => $categoryId])
            ->with('success', 'Rating berhasil disimpan!');
    }

    /**
     * Menyimpan ulasan buku dari user.
     * Setelah berhasil, redirect kembali ke halaman detail buku.
     */
    public function ulasan(Request $request, $categoryId)
    {
        $request->validate([
            'isi_ulasan' => 'required|min:5'
        ]);

        // Simpan ulasan baru ke database
        DB::table('ulasan')->insert([
            'user_id'     => Auth::id(),
            'category_id' => $categoryId,
            'isi_ulasan'  => $request->isi_ulasan,
            'created_at'  => now(),
            'updated_at'  => now()
        ]);

        // Redirect kembali ke halaman detail buku dengan pesan sukses
        return redirect()->route('user.detail-buku', ['id' => $categoryId])
            ->with('success', 'Ulasan berhasil dikirim!');
    }
    
    // --- FITUR KOLEKSI PRIBADI ---
    /**
     * Menampilkan halaman koleksi pribadi user.
     * Koleksi berisi buku yang pernah status pinjamnya 'dipinjam'.
     */
    public function koleksiPribadi()
    {
        $userId = Auth::id();
        
        // Mengambil buku-buku unik yang pernah dipinjam dan statusnya 'dipinjam'
        $koleksi = DB::table('peminjaman')
            ->join('categories', 'peminjaman.category_id', '=', 'categories.id')
            ->where('peminjaman.user_id', $userId)
            ->where('peminjaman.status', 'dipinjam')
            ->select(
                'categories.id',
                'categories.name',
                'categories.deskripsi',
                'categories.penulis',
                'categories.foto',
                DB::raw('MAX(peminjaman.tanggal_pinjam) as tanggal_pinjam_terakhir') // Ambil tanggal pinjam terakhir
            )
            ->groupBy('categories.id', 'categories.name', 'categories.deskripsi', 'categories.penulis', 'categories.foto')
            ->orderByDesc('tanggal_pinjam_terakhir')
            ->get();
    
        return view('user.koleksi_pribadi', compact('koleksi'));
    }
}