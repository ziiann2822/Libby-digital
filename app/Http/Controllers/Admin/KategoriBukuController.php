<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; // Pastikan ini ada

class KategoriBukuController extends Controller
{
    /**
     * Menampilkan daftar kategori buku dengan rating.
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

        return view('admin.kategori_buku', compact('categories'));
    }

    // ... method lainnya (store, update, destroy, detail) tidak perlu diubah
    public function store(Request $request)
    {
        // ... kode store tetap sama
        $request->validate([
            'name'      => 'required|string|max:100',
            'penulis'   => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'stok'      => 'required|integer|min:0',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'name',
            'penulis',
            'deskripsi',
            'stok'
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('kategori', 'public');
        }

        Category::create($data);

        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        // ... kode update tetap sama
        $request->validate([
            'name'      => 'required|string|max:100',
            'penulis'   => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'stok'      => 'required|integer|min:0',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $category = Category::findOrFail($id);

        $data = $request->only([
            'name',
            'penulis',
            'deskripsi',
            'stok'
        ]);

        if ($request->hasFile('foto')) {

            // hapus foto lama (professional)
            if ($category->foto && Storage::disk('public')->exists($category->foto)) {
                Storage::disk('public')->delete($category->foto);
            }

            $data['foto'] = $request->file('foto')
                ->store('kategori', 'public');
        }

        $category->update($data);

        return back()->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy($id)
    {
        // ... kode destroy tetap sama
        $category = Category::findOrFail($id);

        // hapus foto dari storage
        if ($category->foto && Storage::disk('public')->exists($category->foto)) {
            Storage::disk('public')->delete($category->foto);
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus');
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL BUKU DENGAN ULASAN DAN RATING (VIEW ONLY UNTUK ADMIN)
    |--------------------------------------------------------------------------
    */
    public function detail($id)
    {
        // ... kode detail tetap sama
        $buku = Category::findOrFail($id);

        $ulasan = DB::table('ulasan')
            ->join('users', 'ulasan.user_id', '=', 'users.id')
            ->leftJoin('ratings', function ($join) {
                $join->on('ratings.user_id', '=', 'ulasan.user_id')
                     ->on('ratings.category_id', '=', 'ulasan.category_id');
            })
            ->where('ulasan.category_id', $id)
            ->select(
                'users.name', 
                'ulasan.isi_ulasan', 
                'ulasan.created_at',
                'ratings.rating as user_review_rating'
            )
            ->latest()
            ->get();

        $avgRating = DB::table('ratings')
            ->where('category_id', $id)
            ->avg('rating');

        $totalRating = DB::table('ratings')
            ->where('category_id', $id)
            ->count();

        return view('admin.detail_buku', compact('buku', 'ulasan', 'avgRating', 'totalRating'));
    }
}