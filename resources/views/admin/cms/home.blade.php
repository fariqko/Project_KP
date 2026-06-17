@extends('layouts.admin')
@section('title', 'Edit Konten — Beranda')

@section('content')
<form method="POST" action="{{ route('admin.cms.update', 'home') }}" enctype="multipart/form-data" class="space-y-8 max-w-3xl">
    @csrf

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
        <h2 class="font-bold text-gray-700 border-b pb-3">Hero Section</h2>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Sekolah (Judul Hero)</label>
            <input type="text" name="hero_title" value="{{ $content['hero_title'] ?? '' }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tagline</label>
            <input type="text" name="hero_tagline" value="{{ $content['hero_tagline'] ?? '' }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Hero</label>
            <textarea name="hero_desc" rows="3"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">{{ $content['hero_desc'] ?? '' }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Badge (contoh: Terakreditasi A)</label>
            <input type="text" name="hero_badge" value="{{ $content['hero_badge'] ?? '' }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
        <h2 class="font-bold text-gray-700 border-b pb-3">CTA Pendaftaran</h2>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul CTA</label>
            <input type="text" name="cta_title" value="{{ $content['cta_title'] ?? '' }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi CTA</label>
            <textarea name="cta_desc" rows="2"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">{{ $content['cta_desc'] ?? '' }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Teks Tombol CTA</label>
            <input type="text" name="cta_button" value="{{ $content['cta_button'] ?? '' }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
        </div>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="bg-[#1e3a8a] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-900 transition">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.dashboard') }}" class="px-6 py-2.5 rounded-xl text-sm font-semibold border border-gray-300 hover:bg-gray-50 transition">
            Batal
        </a>
    </div>
</form>
@endsection
