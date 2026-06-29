<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        // Galeri - Gallery
        Galeri::create([
            'judul' => 'Pertandingan Badminton Regional',
            'foto' => 'galeri/badminton.png',
            'kategori' => 'Olahraga',
        ]);

        Galeri::create([
            'judul' => 'Tim Basket Putra SMKS CIM',
            'foto' => 'galeri/basket.png',
            'kategori' => 'Olahraga',
        ]);

        Galeri::create([
            'judul' => 'Turnamen Futsal Antar Jurusan',
            'foto' => 'galeri/futsal.png',
            'kategori' => 'Olahraga',
        ]);

        Galeri::create([
            'judul' => 'Studio Penyiaran Broadcast',
            'foto' => 'galeri/Broadcast1.png',
            'kategori' => 'Fasilitas',
        ]);

        Galeri::create([
            'judul' => 'Operasional Studio Broadcast',
            'foto' => 'galeri/broadcast2.png',
            'kategori' => 'Fasilitas',
        ]);

        Galeri::create([
            'judul' => 'Siaran Langsung Acara Sekolah',
            'foto' => 'galeri/broadcast3.png',
            'kategori' => 'Acara',
        ]);

        Galeri::create([
            'judul' => 'Portofolio Desain Grafis Siswa',
            'foto' => 'galeri/dkv1.png',
            'kategori' => 'Karya Siswa',
        ]);

        Galeri::create([
            'judul' => 'Proyek Digital Art DKV',
            'foto' => 'galeri/dkv2.jpg',
            'kategori' => 'Karya Siswa',
        ]);

        Galeri::create([
            'judul' => 'Ekshibisi Desain Komunikasi Visual',
            'foto' => 'galeri/dkv3.png',
            'kategori' => 'Karya Siswa',
        ]);

        Galeri::create([
            'judul' => 'Portfolio Desain Kreatif',
            'foto' => 'galeri/dkv4.png',
            'kategori' => 'Karya Siswa',
        ]);

        Galeri::create([
            'judul' => 'Laboratorium Jaringan Komputer',
            'foto' => 'galeri/tkj2.png',
            'kategori' => 'Fasilitas',
        ]);

        Galeri::create([
            'judul' => 'Laboratorium Praktik TKJ',
            'foto' => 'galeri/tkj4.png',
            'kategori' => 'Fasilitas',
        ]);

        Galeri::create([
            'judul' => 'Pertunjukan Tari Tradisional',
            'foto' => 'galeri/tari.jpeg',
            'kategori' => 'Seni dan Budaya',
        ]);

        Galeri::create([
            'judul' => 'Pasukan Paskibra Sekolah',
            'foto' => 'galeri/paskibra.png',
            'kategori' => 'Organisasi',
        ]);

        Galeri::create([
            'judul' => 'Kompetisi MPLB Pramuka',
            'foto' => 'galeri/mplb.png',
            'kategori' => 'Organisasi',
        ]);

        Galeri::create([
            'judul' => 'Kegiatan Pramuka Outdoor',
            'foto' => 'galeri/mplb1.png',
            'kategori' => 'Organisasi',
        ]);

        Galeri::create([
            'judul' => 'Pelatihan Pramuka Lanjutan',
            'foto' => 'galeri/mplb2.png',
            'kategori' => 'Organisasi',
        ]);

        Galeri::create([
            'judul' => 'Pandangan Umum Sekolah',
            'foto' => 'galeri/sekolah.png',
            'kategori' => 'Sekolah',
        ]);

        Galeri::create([
            'judul' => 'Logo SMKS Cipta Insani Mandiri',
            'foto' => 'galeri/Logo.png',
            'kategori' => 'Identitas',
        ]);
    }
}
