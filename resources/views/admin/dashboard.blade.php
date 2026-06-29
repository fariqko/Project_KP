@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    @foreach ([
        ['label' => 'Total Pendaftar', 'value' => $totalPendaftaran, 'color' => 'bg-blue-600'],
        ['label' => 'Pending',         'value' => $pending,          'color' => 'bg-yellow-500'],
        ['label' => 'Diterima',        'value' => $diterima,         'color' => 'bg-green-600'],
        ['label' => 'Ditolak',         'value' => $ditolak,          'color' => 'bg-red-500'],
    ] as $stat)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
        <p class="text-4xl font-extrabold text-gray-800 mt-1">{{ $stat['value'] }}</p>
        <div class="mt-3 h-1 w-12 rounded-full {{ $stat['color'] }}"></div>
    </div>
    @endforeach
</div>

<div class="grid md:grid-cols-2 gap-6">
    {{-- Kelola Konten --}}
    @can('manage cms')
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-bold text-gray-800 mb-4">Kelola Konten Halaman</h2>
        <div class="space-y-2">
            @foreach ([
                'home'      => ['label' => 'Beranda',          'desc' => 'Hero, tagline, CTA'],
                'profil'    => ['label' => 'Profil Sekolah',   'desc' => 'Visi, misi, keunggulan'],
                'program'   => ['label' => 'Program Keahlian', 'desc' => 'DKV, TKJ, MPLB, Broadcasting'],
                'kesiswaan' => ['label' => 'Kesiswaan',        'desc' => 'Hero kesiswaan'],
                'kontak'    => ['label' => 'Kontak',           'desc' => 'Alamat, telepon, email, maps'],
                'footer'    => ['label' => 'Footer',           'desc' => 'Nama sekolah, tagline, kontak'],
            ] as $slug => $info)
            <a href="{{ route('admin.cms.edit', $slug) }}"
               class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-gray-50 border border-gray-100 transition group">
                <div>
                    <p class="font-semibold text-gray-800 text-sm">{{ $info['label'] }}</p>
                    <p class="text-xs text-gray-400">{{ $info['desc'] }}</p>
                </div>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-[#1e3a8a] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            @endforeach
        </div>
    </div>
    @endcan

    {{-- Shortcut Pendaftaran --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-bold text-gray-800 mb-4">Manajemen Pendaftaran</h2>
        <p class="text-sm text-gray-500 mb-4">Lihat dan kelola data pendaftar PPDB.</p>
        <a href="{{ route('admin.pendaftaran') }}"
           class="inline-flex items-center gap-2 bg-[#1e3a8a] text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-900 transition">
            Lihat Data Pendaftaran
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>

        @can('manage galeri')
        <div class="mt-6 pt-6 border-t border-gray-100 space-y-2">
            <p class="text-xs text-gray-400 mb-2">Kelola Konten Dinamis</p>
            <a href="{{ route('admin.galeri.index') }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl hover:bg-gray-50 border border-gray-100 transition group">
                <span class="text-sm font-semibold text-gray-800">🖼️ Galeri Foto</span>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-[#1e3a8a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('admin.event.index') }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl hover:bg-gray-50 border border-gray-100 transition group">
                <span class="text-sm font-semibold text-gray-800">🏆 Event & Prestasi</span>
                <svg class="w-4 h-4 text-gray-400 group-hover:text-[#1e3a8a]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        @endcan

        <a href="{{ url('/') }}" target="_blank" class="text-sm text-[#1e3a8a] hover:underline flex items-center gap-1 px-4 pt-4">
            Buka Website →
        </a>
    </div>
</div>
@endsection
