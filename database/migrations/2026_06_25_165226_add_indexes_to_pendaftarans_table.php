<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan index pada kolom yang sering digunakan untuk pencarian dan filter
     * agar performa query tidak melambat seiring bertambahnya data pendaftar.
     */
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            // Pencarian nama lengkap (LIKE query) — index biasa tidak optimal untuk LIKE '%...%'
            // tapi tetap membantu untuk query exact match dan sorting
            $table->index('nama_lengkap', 'idx_nama_lengkap');

            // Filter & pencarian no HP
            $table->index('hp', 'idx_hp');

            // Filter status (pending/diterima/ditolak) — sangat sering digunakan
            $table->index('status', 'idx_status');

            // Filter program keahlian
            $table->index('program_keahlian', 'idx_program_keahlian');

            // Index gabungan untuk query filter status + ordering tanggal (paling umum)
            $table->index(['status', 'created_at'], 'idx_status_created_at');
        });
    }

    /**
     * Hapus semua index yang ditambahkan.
     */
    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropIndex('idx_nama_lengkap');
            $table->dropIndex('idx_hp');
            $table->dropIndex('idx_status');
            $table->dropIndex('idx_program_keahlian');
            $table->dropIndex('idx_status_created_at');
        });
    }
};
