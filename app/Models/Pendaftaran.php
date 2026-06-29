<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap', 'jenis_kelamin', 'tempat_lahir',
        'tanggal_lahir', 'agama', 'alamat', 'kelurahan', 'kecamatan',
        'kota', 'provinsi', 'hp', 'asal_sekolah',
        'nama_ayah', 'telepon_ayah', 'nama_ibu', 'telepon_ibu',
        'program_keahlian', 'status', 'file_formulir',
    ];
}
