@extends('layouts.admin')
@section('title', 'Kelola Konten')

@section('content')
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach ([
        'home'      => ['label' => 'Beranda',          'desc' => 'Hero, tagline, CTA pendaftaran'],
        'profil'    => ['label' => 'Profil Sekolah',   'desc' => 'Visi, misi, keunggulan sekolah'],
        'program'   => ['label' => 'Program Keahlian', 'desc' => 'Deskripsi DKV, TKJ, MPLB, Broadcasting'],
        'kesiswaan' => ['label' => 'Kesiswaan',        'desc' => 'Hero halaman kesiswaan'],
        'kontak'    => ['label' => 'Kontak',           'desc' => 'Alamat, telepon, email, WhatsApp, Maps'],
        'footer'    => ['label' => 'Footer',           'desc' => 'Nama sekolah, tagline, info kontak footer'],
    ] as $slug => $info)
    <a href="{{ route('admin.cms.edit', $slug) }}"
       class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 hover:shadow-md hover:border-[#1e3a8a]/30 transition group">
        <h3 class="font-bold text-gray-800 group-hover:text-[#1e3a8a] transition">{{ $info['label'] }}</h3>
        <p class="text-sm text-gray-400 mt-1">{{ $info['desc'] }}</p>
        <span class="mt-4 inline-block text-xs font-semibold text-[#1e3a8a]">Edit →</span>
    </a>
    @endforeach
</div>
@endsection
