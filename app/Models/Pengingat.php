<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengingat extends Model
{
    protected $table = 'pengingat';

    protected $fillable = [
        'peminjaman_id',
        'user_id',
        'pesan'
    ];

    public $timestamps = false; // <<< INI WAJIB
}
