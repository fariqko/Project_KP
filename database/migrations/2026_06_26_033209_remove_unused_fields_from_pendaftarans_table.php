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
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropColumn([
                'nama_panggilan',
                'kewarganegaraan',
                'bahasa_sehari_hari',
                'rt',
                'rw',
                'kode_pos',
                'telepon_rumah',
                'nomor_ijazah',
                'nomor_skhun',
                'pekerjaan_ayah',
                'penghasilan_ayah',
                'pekerjaan_ibu',
                'penghasilan_ibu',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->string('nama_panggilan')->nullable()->after('nama_lengkap');
            $table->string('kewarganegaraan')->default('WNI')->after('agama');
            $table->string('bahasa_sehari_hari')->nullable()->after('kewarganegaraan');
            $table->string('rt')->nullable()->after('alamat');
            $table->string('rw')->nullable()->after('rt');
            $table->string('kode_pos')->nullable()->after('provinsi');
            $table->string('telepon_rumah')->nullable()->after('kode_pos');
            $table->string('nomor_ijazah')->nullable()->after('asal_sekolah');
            $table->string('nomor_skhun')->nullable()->after('nomor_ijazah');
            $table->string('pekerjaan_ayah')->nullable()->after('nama_ayah');
            $table->string('penghasilan_ayah')->nullable()->after('pekerjaan_ayah');
            $table->string('pekerjaan_ibu')->nullable()->after('nama_ibu');
            $table->string('penghasilan_ibu')->nullable()->after('pekerjaan_ibu');
        });
    }
};
