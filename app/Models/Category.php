<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected $fillable = [
        'name',
        'deskripsi',
        'stok',
        'penulis',
        'foto'
    ];

    /* =====================================================
    | RELATIONSHIPS
    |===================================================== */

    // Buku -> banyak peminjaman
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'category_id');
    }

    // Buku -> banyak rating
    public function ratings()
    {
        return $this->hasMany(Rating::class, 'category_id');
    }

    // Buku -> banyak ulasan
    public function ulasan()
    {
        return $this->hasMany(Ulasan::class, 'category_id');
    }

    /* =====================================================
    | HELPER / ACCESSOR
    |===================================================== */

    // Rata-rata rating buku (0 - 5)
    public function averageRating()
    {
        return round($this->ratings()->avg('rating'), 1) ?? 0;
    }

    // Total jumlah rating
    public function totalRating()
    {
        return $this->ratings()->count();
    }

    // Cek apakah stok tersedia
    public function isAvailable()
    {
        return $this->stok > 0;
    }
}
