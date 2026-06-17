<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['judul', 'deskripsi', 'kategori', 'foto', 'level', 'tahun', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];
}
