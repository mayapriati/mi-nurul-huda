<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';
    protected $fillable = [
        'nama_sekolah', 'logo', 'sambutan', 'alamat',
        'telepon', 'email', 'maps_embed', 'fb_url', 'ig_url'
    ];
}