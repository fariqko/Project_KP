@extends('layouts.app')
@section('title', 'Cek Status Pendaftaran — SMKS CIM')

@section('content')
<x-page-hero title="Cek Status Pendaftaran" subtitle="Masukkan nomor HP yang didaftarkan untuk melihat status PPDB Anda" />

<section class="section">
    <div class="max-w-lg mx-auto">

        {{-- Form Cek --}}
        <div class="card p-6 mb-6">
            <form method="GET" action="{{ route('cek-status') }}" class="flex gap-3">
                <input type="text" name="hp" value="{{ request('hp') }}"
                       placeholder="Contoh: 08123456789"
                       required
                       class="flex-1 border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                <button type="submit" class="btn-primary px-5 py-2.5 text-sm">Cek</button>
            </form>
        </div>

        {{-- Hasil --}}
        @if(request()->filled('hp'))
            @if($pendaftaran)
                @php
                    $badgeClass = match($pendaftaran->status) {
                        'diterima' => 'bg-green-100 text-green-700 border-green-200',
                        'ditolak'  => 'bg-red-100 text-red-700 border-red-200',
                        default    => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                    };
                    $icon = match($pendaftaran->status) {
                        'diterima' => '✅',
                        'ditolak'  => '❌',
                        default    => '⏳',
                    };
                    $pesan = match($pendaftaran->status) {
                        'diterima' => 'Selamat! Pendaftaran Anda diterima. Silakan hubungi pihak sekolah untuk informasi selanjutnya.',
                        'ditolak'  => 'Mohon maaf, pendaftaran Anda belum dapat diterima. Silakan hubungi sekolah untuk informasi lebih lanjut.',
                        default    => 'Pendaftaran Anda sedang dalam proses verifikasi. Harap tunggu konfirmasi dari pihak sekolah.',
                    };
                @endphp

                <div class="card p-6 border-2 {{ $badgeClass }}">
                    <div class="text-center mb-4">
                        <span class="text-4xl">{{ $icon }}</span>
                        <h3 class="text-xl font-bold mt-2">{{ $pendaftaran->nama_lengkap }}</h3>
                        <span class="inline-block mt-1 px-3 py-1 rounded-full text-sm font-bold border {{ $badgeClass }}">
                            {{ ucfirst($pendaftaran->status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-sm text-gray-600 mb-4">
                        <div>
                            <p class="text-gray-400 text-xs">Program Keahlian</p>
                            <p class="font-semibold">{{ $pendaftaran->program_keahlian }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Asal Sekolah</p>
                            <p class="font-semibold">{{ $pendaftaran->asal_sekolah }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Tanggal Daftar</p>
                            <p class="font-semibold">{{ $pendaftaran->created_at->format('d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs">Nomor HP</p>
                            <p class="font-semibold">{{ $pendaftaran->hp }}</p>
                        </div>
                    </div>

                    <p class="text-sm text-center text-gray-600 bg-gray-50 rounded-xl p-3">
                        {{ $pesan }}
                    </p>
                </div>

            @else
                <div class="card p-6 text-center border-2 border-gray-200">
                    <span class="text-4xl">🔍</span>
                    <p class="mt-3 font-semibold text-gray-700">Data tidak ditemukan</p>
                    <p class="text-sm text-gray-500 mt-1">Nomor HP <strong>{{ request('hp') }}</strong> tidak terdaftar.<br>Pastikan nomor yang dimasukkan sesuai saat mendaftar.</p>
                </div>
            @endif
        @endif

        <p class="text-center text-sm text-gray-500 mt-6">
            Butuh bantuan? Hubungi kami di halaman
            <a href="{{ route('kontak') }}" class="text-primary font-semibold hover:underline">Kontak</a>.
        </p>
    </div>
</section>
@endsection
