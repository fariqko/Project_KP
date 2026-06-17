<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $fillable = [
        'nama_lengkap', 'nama_panggilan', 'jenis_kelamin', 'tempat_lahir',
        'tanggal_lahir', 'agama', 'kewarganegaraan', 'bahasa_sehari_hari',
        'alamat', 'rt', 'rw', 'kelurahan', 'kecamatan', 'kota', 'provinsi',
        'kode_pos', 'telepon_rumah', 'hp',
        'asal_sekolah', 'nomor_ijazah', 'nomor_skhun',
        'nama_ayah', 'pekerjaan_ayah', 'penghasilan_ayah', 'telepon_ayah',
        'nama_ibu', 'pekerjaan_ibu', 'penghasilan_ibu', 'telepon_ibu',
        'program_keahlian', 'status', 'file_formulir',
    ];
}
