@extends('layouts.admin')
@section('title', 'Detail Pendaftaran')

@section('content')
<div class="max-w-3xl">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-800">{{ $pendaftaran->nama_lengkap }}</h2>
            <p class="text-sm text-gray-400 mt-0.5">Daftar: {{ $pendaftaran->created_at->format('d F Y, H:i') }}</p>
        </div>
        <div class="flex gap-2">
            @php $badge = match($pendaftaran->status) {
                'diterima' => 'bg-green-100 text-green-700',
                'ditolak'  => 'bg-red-100 text-red-700',
                default    => 'bg-yellow-100 text-yellow-700',
            }; @endphp
            <span class="px-3 py-1 rounded-full text-sm font-bold {{ $badge }}">{{ ucfirst($pendaftaran->status) }}</span>
            <a href="{{ route('admin.pendaftaran.edit', $pendaftaran) }}"
               class="bg-yellow-400 hover:bg-yellow-500 text-white font-bold px-4 py-1.5 rounded-xl text-sm transition">Edit</a>
            <a href="{{ route('admin.pendaftaran') }}"
               class="border border-gray-300 text-gray-600 hover:bg-gray-50 font-bold px-4 py-1.5 rounded-xl text-sm transition">← Kembali</a>
        </div>
    </div>

    @php
    function row($label, $value) {
        return '<div class="grid grid-cols-3 gap-2 py-2.5 border-b border-gray-100 last:border-0">
            <span class="text-sm text-gray-400">'.$label.'</span>
            <span class="col-span-2 text-sm font-medium text-gray-800">'.($value ?: '<span class=\'text-gray-300\'>—</span>').'</span>
        </div>';
    }
    @endphp

    {{-- A. Data Siswa --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4">
        <h3 class="text-sm font-bold uppercase tracking-wider text-[#1e3a8a] mb-4">Data Siswa</h3>
        {!! row('Nama Lengkap', $pendaftaran->nama_lengkap) !!}
        {!! row('Jenis Kelamin', $pendaftaran->jenis_kelamin) !!}
        {!! row('Tempat Lahir', $pendaftaran->tempat_lahir) !!}
        {!! row('Tanggal Lahir', \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->format('d F Y')) !!}
        {!! row('Agama', $pendaftaran->agama) !!}
        {!! row('No. HP', $pendaftaran->hp) !!}
    </div>

    {{-- B. Alamat --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4">
        <h3 class="text-sm font-bold uppercase tracking-wider text-[#1e3a8a] mb-4">Alamat</h3>
        {!! row('Alamat', $pendaftaran->alamat) !!}
        {!! row('RT / RW', ($pendaftaran->rt && $pendaftaran->rw) ? $pendaftaran->rt.' / '.$pendaftaran->rw : null) !!}
        {!! row('Kelurahan', $pendaftaran->kelurahan) !!}
        {!! row('Kecamatan', $pendaftaran->kecamatan) !!}
        {!! row('Kota', $pendaftaran->kota) !!}
        {!! row('Provinsi', $pendaftaran->provinsi) !!}
    </div>

    {{-- C. Pendidikan --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4">
        <h3 class="text-sm font-bold uppercase tracking-wider text-[#1e3a8a] mb-4">Pendidikan</h3>
        {!! row('Asal Sekolah', $pendaftaran->asal_sekolah) !!}
        {!! row('Program Keahlian', $pendaftaran->program_keahlian) !!}
    </div>

    {{-- D. Orang Tua --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4">
        <h3 class="text-sm font-bold uppercase tracking-wider text-[#1e3a8a] mb-4">Data Orang Tua / Wali</h3>
        {!! row('Nama Ayah', $pendaftaran->nama_ayah) !!}
        {!! row('No. HP Ayah', $pendaftaran->telepon_ayah) !!}
        {!! row('Nama Ibu', $pendaftaran->nama_ibu) !!}
        {!! row('No. HP Ibu', $pendaftaran->telepon_ibu) !!}
    </div>

    {{-- E. Formulir --}}
    @if($pendaftaran->file_formulir)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-bold uppercase tracking-wider text-[#1e3a8a] mb-4">File Formulir</h3>
        <a href="{{ Storage::url($pendaftaran->file_formulir) }}" target="_blank"
           class="inline-flex items-center gap-2 text-[#1e3a8a] font-semibold hover:underline text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
            </svg>
            Lihat File Formulir
        </a>
    </div>
    @endif

</div>
@endsection
