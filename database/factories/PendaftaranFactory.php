<?php

namespace Database\Factories;

use App\Models\Pendaftaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class PendaftaranFactory extends Factory
{
    protected $model = Pendaftaran::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenisKelamin = $this->faker->randomElement(['Laki-laki', 'Perempuan']);
        
        // Custom name generation to sound Indonesian and match gender
        if ($jenisKelamin === 'Laki-laki') {
            $namaLengkap = $this->faker->firstNameMale() . ' ' . $this->faker->lastName();
            $namaPanggilan = explode(' ', $namaLengkap)[0];
        } else {
            $namaLengkap = $this->faker->firstNameFemale() . ' ' . $this->faker->lastName();
            $namaPanggilan = explode(' ', $namaLengkap)[0];
        }

        $kotaPilihan = [
            ['kota' => 'Bandung', 'provinsi' => 'Jawa Barat', 'kode_pos' => '40115'],
            ['kota' => 'Cimahi', 'provinsi' => 'Jawa Barat', 'kode_pos' => '40511'],
            ['kota' => 'Jakarta Barat', 'provinsi' => 'DKI Jakarta', 'kode_pos' => '11210'],
            ['kota' => 'Jakarta Selatan', 'provinsi' => 'DKI Jakarta', 'kode_pos' => '12110'],
            ['kota' => 'Surabaya', 'provinsi' => 'Jawa Timur', 'kode_pos' => '60111'],
            ['kota' => 'Semarang', 'provinsi' => 'Jawa Tengah', 'kode_pos' => '50111'],
            ['kota' => 'Yogyakarta', 'provinsi' => 'DI Yogyakarta', 'kode_pos' => '55111'],
        ];

        $lokasi = $this->faker->randomElement($kotaPilihan);

        $pekerjaan = ['PNS', 'Karyawan Swasta', 'Wiraswasta', 'Buruh', 'Petani', 'Tidak Bekerja'];
        $penghasilan = [
            'Kurang dari Rp 1.000.000',
            'Rp 1.000.000 - Rp 3.000.000',
            'Rp 3.000.000 - Rp 5.000.000',
            'Rp 5.000.000 - Rp 10.000.000',
            'Lebih dari Rp 10.000.000'
        ];

        $smpPilihan = [
            'SMP Negeri 1 ' . $lokasi['kota'],
            'SMP Negeri 2 ' . $lokasi['kota'],
            'SMP Negeri 5 ' . $lokasi['kota'],
            'SMP Swasta Pasundan',
            'SMP IT Al-Madinah',
            'SMP Kristen Yusuf',
            'Mts Negeri 1 ' . $lokasi['kota']
        ];

        // Weighted status distributions (e.g. 50% pending, 35% diterima, 15% ditolak)
        $status = $this->faker->randomElement([
            'pending', 'pending', 'pending', 'pending', 'pending',
            'diterima', 'diterima', 'diterima', 'diterima',
            'ditolak', 'ditolak'
        ]);

        // Weighted religion (majority Islam in Indonesia)
        $agama = $this->faker->randomElement([
            'Islam', 'Islam', 'Islam', 'Islam', 'Islam', 
            'Katolik', 'Protestan', 'Hindu', 'Budha'
        ]);

        return [
            'nama_lengkap' => $namaLengkap,
            'jenis_kelamin' => $jenisKelamin,
            'tempat_lahir' => $lokasi['kota'],
            'tanggal_lahir' => $this->faker->dateTimeBetween('-18 years', '-15 years')->format('Y-m-d'),
            'agama' => $agama,
            
            'alamat' => 'Jl. ' . $this->faker->streetName() . ' No. ' . $this->faker->numberBetween(1, 150),
            'kelurahan' => $this->faker->streetName(), // placeholder for local village name
            'kecamatan' => $this->faker->streetName(), // placeholder for district
            'kota' => $lokasi['kota'],
            'provinsi' => $lokasi['provinsi'],
            'hp' => '08' . $this->faker->numberBetween(11111111, 999999999),
            
            'asal_sekolah' => $this->faker->randomElement($smpPilihan),
            
            'nama_ayah' => $this->faker->name('male'),
            'telepon_ayah' => '08' . $this->faker->numberBetween(11111111, 999999999),
            
            'nama_ibu' => $this->faker->name('female'),
            'telepon_ibu' => '08' . $this->faker->numberBetween(11111111, 999999999),
            
            'program_keahlian' => $this->faker->randomElement(['DKV', 'TKJ', 'MPLB', 'Broadcasting']),
            'status' => $status,
            'file_formulir' => null,
        ];
    }
}
