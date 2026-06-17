@extends('layouts.admin')
@section('title', 'Edit Konten — Kontak')

@section('content')
<form method="POST" action="{{ route('admin.cms.update', 'kontak') }}" class="space-y-8 max-w-3xl">
    @csrf

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
        <h2 class="font-bold text-gray-700 border-b pb-3">Informasi Kontak</h2>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
            <textarea name="alamat" rows="2"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">{{ $content['alamat'] ?? '' }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                <input type="text" name="telepon" value="{{ $content['telepon'] ?? '' }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ $content['email'] ?? '' }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Instagram</label>
                <input type="text" name="instagram" value="{{ $content['instagram'] ?? '' }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp (format: 628xxx)</label>
                <input type="text" name="whatsapp" value="{{ $content['whatsapp'] ?? '' }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Google Maps Embed URL</label>
            <textarea name="maps_embed" rows="3"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">{{ $content['maps_embed'] ?? '' }}</textarea>
            <p class="text-xs text-gray-400 mt-1">Salin URL dari Google Maps → Share → Embed a map → Copy HTML, ambil bagian src="..."</p>
        </div>
    </div>

    <div class="flex gap-3">
        <button type="submit" class="bg-[#1e3a8a] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-900 transition">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.dashboard') }}" class="px-6 py-2.5 rounded-xl text-sm font-semibold border border-gray-300 hover:bg-gray-50 transition">Batal</a>
    </div>
</form>
@endsection
