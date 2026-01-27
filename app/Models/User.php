<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /* =====================================================
    | MASS ASSIGNMENT
    |===================================================== */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'alamat',         // DITAMBAHKAN
        'nomor_telepon',  // DITAMBAHKAN
        'foto_profil',    // DITAMBAHKAN
    ];

    /* =====================================================
    | HIDDEN ATTRIBUTES
    |===================================================== */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /* =====================================================
    | TYPE CASTING
    |===================================================== */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /* =====================================================
    | RELATIONSHIPS
    |===================================================== */

    // User -> banyak peminjaman
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    // User -> banyak rating
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    // User -> banyak ulasan
    public function ulasan()
    {
        return $this->hasMany(Ulasan::class);
    }

    /* =====================================================
    | ROLE HELPERS
    |===================================================== */

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPetugas()
    {
        return $this->role === 'petugas';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    /* =====================================================
    | RATING & ULASAN HELPERS
    |===================================================== */

    // cek apakah user sudah rating buku tertentu
    public function hasRated($categoryId)
    {
        return $this->ratings()
            ->where('category_id', $categoryId)
            ->exists();
    }

    // cek apakah user sudah ulasan buku tertentu
    public function hasReviewed($categoryId)
    {
        return $this->ulasan()
            ->where('category_id', $categoryId)
            ->exists();
    }
}