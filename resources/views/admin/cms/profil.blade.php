@extends('layouts.admin')
@section('title', 'Edit Konten — Profil Sekolah')

@section('content')
<form method="POST" action="{{ route('admin.cms.update', 'profil') }}" class="space-y-8 max-w-3xl">
    @csrf

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
        <h2 class="font-bold text-gray-700 border-b pb-3">Visi & Misi</h2>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Visi Sekolah</label>
            <textarea name="visi" rows="3"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">{{ $content['visi'] ?? '' }}</textarea>
        </div>

        @foreach ([1, 2, 3] as $i)
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Misi {{ $i }}</label>
            <textarea name="misi_{{ $i }}" rows="2"
                      class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">{{ $content["misi_{$i}"] ?? '' }}</textarea>
        </div>
        @endforeach
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-5">
        <h2 class="font-bold text-gray-700 border-b pb-3">Keunggulan Sekolah (6 poin)</h2>

        @foreach (range(1, 6) as $i)
        <div class="grid grid-cols-3 gap-3 items-start">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Judul {{ $i }}</label>
                <input type="text" name="keunggulan_{{ $i }}_title" value="{{ $content["keunggulan_{$i}_title"] ?? '' }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
            </div>
            <div class="col-span-2">
                <label class="block text-xs font-medium text-gray-500 mb-1">Deskripsi {{ $i }}</label>
                <input type="text" name="keunggulan_{{ $i }}_desc" value="{{ $content["keunggulan_{$i}_desc"] ?? '' }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1e3a8a]">
            </div>
        </div>
        @endforeach
    </div>

    <div class="flex gap-3">
        <button type="submit" class="bg-[#1e3a8a] text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-900 transition">
            Simpan Perubahan
        </button>
        <a href="{{ route('admin.dashboard') }}" class="px-6 py-2.5 rounded-xl text-sm font-semibold border border-gray-300 hover:bg-gray-50 transition">Batal</a>
    </div>
</form>
@endsection
