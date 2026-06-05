<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruStaf extends Model
{
    protected $table = 'guru_staf';
    protected $fillable = [
        'nama', 'nip', 'jabatan',
        'pendidikan', 'foto', 'jenis'
    ];
}