<?php

namespace Database\Seeders;

use App\Models\Pendaftaran;
use Illuminate\Database\Seeder;

class PendaftaranSeeder extends Seeder
{
    /**
     * Jumlah pendaftar yang ingin digenerate.
     * Silakan ubah angka di bawah ini untuk mengatur jumlah data yang di-seed.
     *
     * @var int
     */
    public static int $jumlahPendaftar = 100;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Generate applicants based on count
        Pendaftaran::factory()->count(self::$jumlahPendaftar)->create();

        $this->command->info("Berhasil meng-seed " . self::$jumlahPendaftar . " data calon pendaftar.");
    }
}
