@extends('layouts.admin')
@section('title', 'Edit Konten — Program Keahlian')

@section('content')
<form method="POST" action="{{ route('admin.cms.update', 'program') }}" class="space-y-6 max-w-3xl">
    @csrf

    @foreach ([
        'dkv'  => 'DKV — Desain Komunikasi Visual',
        'tkj'  => 'TKJ — Teknik Komputer & Jaringan',
        'mplb' => 'MPLB — Manajemen Perkantoran & Layanan Bisnis',
        'bc'   => 'BC — Broadcasting',
    ] as $kode => $label)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
        <h2 class="font-bold text-gray-700 border-b pb-3">{{ $label }}</h2>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Jurusan</label>
            <input type="text" name="{{ $kode }}_nama" value="{{ $content["{$kode}_nama"] ?? '' }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="{{ $kode }}_desc" rows="3"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">{{ $content["{$kode}_desc"] ?? '' }}</textarea>
        </div>
    </div>
    @endforeach

    <div class="flex gap-3">
        <button type="submit" class="bg-[#1e3a8a] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-900 transition">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.dashboard') }}" class="px-6 py-2.5 rounded-xl text-sm font-semibold border border-gray-300 hover:bg-gray-50 transition">Batal</a>
    </div>
</form>
@endsection
