<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $table = 'berita';
    protected $fillable = [
        'user_id', 'judul', 'slug', 'konten',
        'gambar', 'kategori', 'status', 'published_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}