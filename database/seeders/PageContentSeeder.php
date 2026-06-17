<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PageContent;

class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        $contents = [
            // ── HOME ──────────────────────────────────────────────────────────
            ['page' => 'home', 'key' => 'hero_title',       'value' => 'SMKS Cipta Insani Mandiri'],
            ['page' => 'home', 'key' => 'hero_tagline',     'value' => 'Kreatif · Santun · Berkarakter'],
            ['page' => 'home', 'key' => 'hero_desc',        'value' => 'Sekolah Menengah Kejuruan unggulan di Beji, Depok yang membentuk generasi siap kerja dan berakhlak mulia melalui pendidikan Islami berwawasan kebangsaan.'],
            ['page' => 'home', 'key' => 'hero_badge',       'value' => 'Terakreditasi A'],
            ['page' => 'home', 'key' => 'cta_title',        'value' => 'Tunggu Apa Lagi? Ayo Menjadi Bagian Dari Kami!'],
            ['page' => 'home', 'key' => 'cta_desc',         'value' => 'Gelombang 1 Pendaftaran (08 Januari - 08 Maret 2026) telah dibuka. Daftar sekarang dan dapatkan beasiswa serta subsidi silang!'],
            ['page' => 'home', 'key' => 'cta_button',       'value' => 'Daftar SPMB Sekarang'],

            // ── PROFIL ────────────────────────────────────────────────────────
            ['page' => 'profil', 'key' => 'visi',           'value' => 'Unggul dalam layanan pembelajaran, kegiatan berwawasan islami, religius, nyaman, aman dan berkarakter'],
            ['page' => 'profil', 'key' => 'misi_1',         'value' => 'Membangun karakter siswa melalui pendidikan formal, non-formal, dan wawasan kebangsaan.'],
            ['page' => 'profil', 'key' => 'misi_2',         'value' => 'Meningkatkan kerjasama dengan orangtua siswa dalam pembentukan karakter dan prestasi siswa.'],
            ['page' => 'profil', 'key' => 'misi_3',         'value' => 'Menyelenggarakan pendidikan kejuruan yang relevan dengan kebutuhan industri masa kini.'],
            ['page' => 'profil', 'key' => 'keunggulan_1_title', 'value' => 'Bebas Biaya Gedung'],
            ['page' => 'profil', 'key' => 'keunggulan_1_desc',  'value' => 'Tidak ada uang gedung, uang pangkal, dan uang praktik.'],
            ['page' => 'profil', 'key' => 'keunggulan_2_title', 'value' => 'Beasiswa Pendidikan'],
            ['page' => 'profil', 'key' => 'keunggulan_2_desc',  'value' => 'Tersedia program beasiswa bagi siswa berprestasi.'],
            ['page' => 'profil', 'key' => 'keunggulan_3_title', 'value' => 'Sistem Infaq'],
            ['page' => 'profil', 'key' => 'keunggulan_3_desc',  'value' => 'Biaya bulanan fleksibel berbasis infaq untuk mendukung sosial.'],
            ['page' => 'profil', 'key' => 'keunggulan_4_title', 'value' => 'Kurikulum Islami'],
            ['page' => 'profil', 'key' => 'keunggulan_4_desc',  'value' => 'Muatan Islami 10 jam untuk pembentukan karakter mulia.'],
            ['page' => 'profil', 'key' => 'keunggulan_5_title', 'value' => 'SDGs & Lingkungan'],
            ['page' => 'profil', 'key' => 'keunggulan_5_desc',  'value' => 'Kurikulum berbasis SDGs dan Project berwawasan lingkungan.'],
            ['page' => 'profil', 'key' => 'keunggulan_6_title', 'value' => 'Layanan Nyaman'],
            ['page' => 'profil', 'key' => 'keunggulan_6_desc',  'value' => 'Fasilitas pembelajaran yang aman, religius, dan nyaman.'],

            // ── PROGRAM ───────────────────────────────────────────────────────
            ['page' => 'program', 'key' => 'dkv_nama',      'value' => 'Desain Komunikasi Visual'],
            ['page' => 'program', 'key' => 'dkv_desc',      'value' => 'Membentuk desainer grafis profesional yang menguasai prinsip desain, branding, ilustrasi, fotografi, hingga motion graphics dalam ekosistem digital.'],
            ['page' => 'program', 'key' => 'tkj_nama',      'value' => 'Teknik Komputer & Jaringan'],
            ['page' => 'program', 'key' => 'tkj_desc',      'value' => 'Mempersiapkan teknisi jaringan dan administrator sistem yang handal dalam mengelola infrastruktur IT, server, dan keamanan data.'],
            ['page' => 'program', 'key' => 'mplb_nama',     'value' => 'Manajemen Perkantoran & Layanan Bisnis'],
            ['page' => 'program', 'key' => 'mplb_desc',     'value' => 'Mencetak tenaga administrasi profesional yang menguasai tata kelola perkantoran modern, korespondensi digital, dan layanan bisnis prima.'],
            ['page' => 'program', 'key' => 'bc_nama',       'value' => 'Broadcasting'],
            ['page' => 'program', 'key' => 'bc_desc',       'value' => 'Mengasah kreativitas dalam produksi konten multimedia, teknik pengambilan gambar, editing profesional, hingga manajemen siaran digital.'],

            // ── KESISWAAN ─────────────────────────────────────────────────────
            ['page' => 'kesiswaan', 'key' => 'hero_title',  'value' => 'Kesiswaan'],
            ['page' => 'kesiswaan', 'key' => 'hero_desc',   'value' => 'Pengembangan potensi siswa melalui berbagai kegiatan intra dan ekstrakurikuler yang terstruktur.'],

            // ── KONTAK ────────────────────────────────────────────────────────
            ['page' => 'kontak', 'key' => 'alamat',         'value' => 'Jl. Curugan No 94 RT 06/12 Tanah Baru, Beji, Kota Depok, Jawa Barat'],
            ['page' => 'kontak', 'key' => 'telepon',        'value' => '0857-7711-9248'],
            ['page' => 'kontak', 'key' => 'email',          'value' => 'info@smkcim.sch.id'],
            ['page' => 'kontak', 'key' => 'instagram',      'value' => '@smkcimdepok'],
            ['page' => 'kontak', 'key' => 'whatsapp',       'value' => '6281389531276'],
            ['page' => 'kontak', 'key' => 'maps_embed',     'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.1778224239856!2d106.7965392760229!3d-6.371028893619143!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ef9b21d690a1%3A0x487b90edfe5abfd1!2sSMK%20Cipta%20Insani%20Mandiri!5e0!3m2!1sid!2sid!4v1778122828805!5m2!1sid!2sid'],

            // ── FOOTER ────────────────────────────────────────────────────────
            ['page' => 'footer', 'key' => 'nama_sekolah',   'value' => 'SMKS Cipta Insani Mandiri'],
            ['page' => 'footer', 'key' => 'akreditasi',     'value' => 'Terakreditasi A'],
            ['page' => 'footer', 'key' => 'deskripsi',      'value' => 'Unggul dalam layanan pembelajaran, kegiatan berwawasan islami, religius, nyaman, aman dan berkarakter melalui pendidikan formal, non-formal, dan wawasan kebangsaan.'],
            ['page' => 'footer', 'key' => 'tagline',        'value' => 'KREATIF · SANTUN · BERKARAKTER'],
            ['page' => 'footer', 'key' => 'alamat',         'value' => 'Jalan Curugan No 94 RT 06/12 Tanah Baru, Beji, Kota Depok, Jawa Barat'],
            ['page' => 'footer', 'key' => 'telepon',        'value' => '0857-7711-9248'],
            ['page' => 'footer', 'key' => 'instagram',      'value' => '@smkcimdepok'],
            ['page' => 'footer', 'key' => 'email',          'value' => 'info@smkcim.sch.id'],
        ];

        foreach ($contents as $item) {
            PageContent::updateOrCreate(
                ['page' => $item['page'], 'key' => $item['key']],
                ['value' => $item['value']]
            );
        }
    }
}
