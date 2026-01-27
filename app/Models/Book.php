<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';

    protected $fillable = [
        'category_id',
        'judul',
        'penulis',
        'stok',
        'foto'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
