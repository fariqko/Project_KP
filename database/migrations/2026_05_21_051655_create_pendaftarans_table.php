<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            // A. Data Siswa
            $table->string('nama_lengkap');
            $table->string('nama_panggilan')->nullable();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('agama', ['Islam', 'Katolik', 'Hindu', 'Budha', 'Protestan']);
            $table->string('kewarganegaraan')->default('WNI');
            $table->string('bahasa_sehari_hari')->nullable();
            // B. Tempat Tinggal
            $table->text('alamat');
            $table->string('rt')->nullable();
            $table->string('rw')->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kota')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kode_pos')->nullable();
            $table->string('telepon_rumah')->nullable();
            $table->string('hp');
            // D. Pendidikan
            $table->string('asal_sekolah');
            $table->string('nomor_ijazah')->nullable();
            $table->string('nomor_skhun')->nullable();
            // E. Data Ayah
            $table->string('nama_ayah');
            $table->string('pekerjaan_ayah')->nullable();
            $table->string('penghasilan_ayah')->nullable();
            $table->string('telepon_ayah')->nullable();
            // F. Data Ibu
            $table->string('nama_ibu');
            $table->string('pekerjaan_ibu')->nullable();
            $table->string('penghasilan_ibu')->nullable();
            $table->string('telepon_ibu')->nullable();
            // Program Keahlian
            $table->enum('program_keahlian', ['DKV', 'TKJ', 'MPLB', 'Broadcasting']);
            $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};
