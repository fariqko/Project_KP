@extends('layouts.admin')
@section('title', 'Edit Konten — Footer')

@section('content')
<form method="POST" action="{{ route('admin.cms.update', 'footer') }}" class="space-y-8 max-w-3xl">
    @csrf

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
        <h2 class="font-bold text-gray-700 border-b pb-3">Identitas Sekolah</h2>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Sekolah</label>
                <input type="text" name="nama_sekolah" value="{{ $content['nama_sekolah'] ?? '' }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Akreditasi</label>
                <input type="text" name="akreditasi" value="{{ $content['akreditasi'] ?? '' }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Footer</label>
            <textarea name="deskripsi" rows="3"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">{{ $content['deskripsi'] ?? '' }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tagline</label>
            <input type="text" name="tagline" value="{{ $content['tagline'] ?? '' }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
        <h2 class="font-bold text-gray-700 border-b pb-3">Kontak Footer</h2>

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
                <label class="block text-sm font-medium text-gray-700 mb-1">Instagram</label>
                <input type="text" name="instagram" value="{{ $content['instagram'] ?? '' }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ $content['email'] ?? '' }}"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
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
