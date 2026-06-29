<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        // Prestasi - Achievements
        Event::create([
            'judul' => 'Juara 1 Badminton Tingkat Nasional',
            'deskripsi' => 'Tim badminton SMKS Cipta Insani Mandiri berhasil meraih juara 1 dalam kompetisi badminton tingkat nasional. Prestasi gemilang ini membuktikan dedikasi dan kerja keras para siswa dalam mengembangkan bakat olahraga.',
            'kategori' => 'Prestasi',
            'foto' => 'events/badminton.png',
            'level' => 'Nasional',
            'tahun' => 2025,
            'aktif' => true,
        ]);

        Event::create([
            'judul' => 'Pemenang Basket Cup Regional',
            'deskripsi' => 'Tim basket putra kami meraih juara dalam Basketball Cup Regional 2025. Tim yang solid dan terkoordinasi dengan baik berhasil mengalahkan setiap lawan di setiap pertandingan hingga final.',
            'kategori' => 'Prestasi',
            'foto' => 'events/basket.png',
            'level' => 'Regional',
            'tahun' => 2025,
            'aktif' => true,
        ]);

        Event::create([
            'judul' => 'Juara Futsal Pelajar Se-Jawa',
            'deskripsi' => 'Dengan performa spektakuler, tim futsal SMKS CIM memenangkan turnamen Futsal Pelajar Se-Jawa 2024. Strategi serangan yang efektif dan pertahanan yang solid menjadi kunci kesuksesan mereka.',
            'kategori' => 'Prestasi',
            'foto' => 'events/futsal.png',
            'level' => 'Regional',
            'tahun' => 2024,
            'aktif' => true,
        ]);

        Event::create([
            'judul' => 'Penghargaan MPLB Terbaik Se-Kabupaten',
            'deskripsi' => 'Juara dalam ajang Musabaqah Pramuka dan Latihan Bulanan (MPLB) se-Kabupaten. Kegiatan pramuka di SMKS CIM menghasilkan anggota-anggota berkualitas dengan semangat tinggi.',
            'kategori' => 'Prestasi',
            'foto' => 'events/mplb.png',
            'level' => 'Kabupaten',
            'tahun' => 2024,
            'aktif' => true,
        ]);

        Event::create([
            'judul' => 'Juara Kompetisi MPLB Tingkat Provinsi',
            'deskripsi' => 'Pencapaian luar biasa saat meraih juara kompetisi MPLB Provinsi. Para anggota pramuka kami menunjukkan kemampuan kepemimpinan dan disiplin yang tinggi dalam setiap tantangan.',
            'kategori' => 'Prestasi',
            'foto' => 'events/mplb1.png',
            'level' => 'Provinsi',
            'tahun' => 2023,
            'aktif' => true,
        ]);

        // Kegiatan - Activities
        Event::create([
            'judul' => 'Program Penyiaran Sekolah',
            'deskripsi' => 'Program penyiaran yang ditampilkan melalui broadcasting system sekolah memberikan informasi penting kepada seluruh siswa dan guru setiap harinya. Konten edukatif dan menghibur menjadi prioritas utama.',
            'kategori' => 'Kegiatan',
            'foto' => 'events/broadcast1.png',
            'level' => 'Internal',
            'tahun' => 2025,
            'aktif' => true,
        ]);

        Event::create([
            'judul' => 'Studio Broadcast Siswa',
            'deskripsi' => 'Fasilitas studio broadcast modern di sekolah memungkinkan siswa jurusan Broadcasting untuk mendapatkan pengalaman langsung dalam produksi konten. Studio ini dilengkapi dengan peralatan profesional dan standar industri.',
            'kategori' => 'Kegiatan',
            'foto' => 'events/broadcast2.png',
            'level' => 'Internal',
            'tahun' => 2025,
            'aktif' => true,
        ]);

        Event::create([
            'judul' => 'Siaran Ulang Tahun Sekolah',
            'deskripsi' => 'Acara perayaan ulang tahun sekolah disiarkan secara live melalui sistem penyiaran internal dengan melibatkan seluruh siswa dan guru dalam suatu acara spektakuler dan meriah.',
            'kategori' => 'Kegiatan',
            'foto' => 'events/broadcast3.png',
            'level' => 'Internal',
            'tahun' => 2025,
            'aktif' => true,
        ]);

        Event::create([
            'judul' => 'Pameran Desain Grafis dan DKV',
            'deskripsi' => 'Siswa jurusan Desain Komunikasi Visual memamerkan karya-karya desain mereka yang mencakup graphic design, digital art, dan branding. Pameran ini menampilkan kreativitas dan inovasi siswa dalam dunia desain.',
            'kategori' => 'Kegiatan',
            'foto' => 'events/dkv1.png',
            'level' => 'Internal',
            'tahun' => 2025,
            'aktif' => true,
        ]);

        Event::create([
            'judul' => 'Workshop Desain Digital',
            'deskripsi' => 'Workshop intensif tentang desain digital dan tools profesional diselenggarakan untuk meningkatkan skill siswa DKV. Pembimbing dari industri kreatif memberikan sharing pengalaman dan best practices.',
            'kategori' => 'Kegiatan',
            'foto' => 'events/dkv2.jpg',
            'level' => 'Internal',
            'tahun' => 2024,
            'aktif' => true,
        ]);

        Event::create([
            'judul' => 'Proyek Kolaborasi Desain Grafis',
            'deskripsi' => 'Siswa DKV bekerja sama dengan industri lokal untuk membuat desain profesional. Proyek ini memberikan pengalaman real-world dan portfolio yang valuable untuk karir mereka di bidang desain.',
            'kategori' => 'Kegiatan',
            'foto' => 'events/dkv3.png',
            'level' => 'Internal',
            'tahun' => 2024,
            'aktif' => true,
        ]);

        Event::create([
            'judul' => 'Pelatihan Jaringan Komputer TKJ',
            'deskripsi' => 'Siswa Teknik Komputer dan Jaringan (TKJ) mendapatkan pelatihan teknis tentang konfigurasi jaringan, server, dan sistem operasi. Laboratorium dilengkapi dengan equipment terkini untuk praktik langsung.',
            'kategori' => 'Kegiatan',
            'foto' => 'events/tkj2.png',
            'level' => 'Internal',
            'tahun' => 2025,
            'aktif' => true,
        ]);

        Event::create([
            'judul' => 'Festival Seni dan Budaya',
            'deskripsi' => 'Acara tahunan yang menampilkan berbagai pertunjukan seni tradisional, tari, musik, dan budaya. Para siswa menampilkan bakat mereka dalam suasana yang penuh kegembiraan dan apresiasi budaya lokal.',
            'kategori' => 'Kegiatan',
            'foto' => 'events/tari.jpeg',
            'level' => 'Internal',
            'tahun' => 2025,
            'aktif' => true,
        ]);

        Event::create([
            'judul' => 'Upacara Paskibra Hari Besar Nasional',
            'deskripsi' => 'Pasukan Paskibra SMKS Cipta Insani Mandiri dengan konsisten menampilkan ceremonial yang tertib dan disiplin dalam setiap perayaan hari besar nasional. Mereka menjadi bagian penting dari upacara-upacara penting di sekolah.',
            'kategori' => 'Kegiatan',
            'foto' => 'events/paskibra.png',
            'level' => 'Internal',
            'tahun' => 2025,
            'aktif' => true,
        ]);
    }
}
