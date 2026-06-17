@extends('layouts.admin')
@section('title', $event ? 'Edit Event' : 'Tambah Event')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <h2 class="font-bold text-gray-800 mb-6">{{ $event ? 'Edit Event' : 'Tambah Event Baru' }}</h2>

    <form action="{{ $event ? route('admin.event.update', $event) : route('admin.event.store') }}"
          method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($event) @method('PUT') @endif

        <div>
            <label class="text-sm font-semibold text-gray-700 mb-1 block">Judul *</label>
            <input type="text" name="judul" required value="{{ old('judul', $event?->judul) }}"
                   class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('judul')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-semibold text-gray-700 mb-1 block">Kategori *</label>
                <select name="kategori" required class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Prestasi" {{ old('kategori', $event?->kategori) === 'Prestasi' ? 'selected' : '' }}>Prestasi</option>
                    <option value="Kegiatan" {{ old('kategori', $event?->kategori) === 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                </select>
            </div>
            <div>
                <label class="text-sm font-semibold text-gray-700 mb-1 block">Level</label>
                <input type="text" name="level" value="{{ old('level', $event?->level) }}" placeholder="Nasional / Internasional"
                       class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-semibold text-gray-700 mb-1 block">Tahun</label>
                <input type="number" name="tahun" value="{{ old('tahun', $event?->tahun) }}" min="2000" max="2099" placeholder="{{ date('Y') }}"
                       class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex items-end pb-1">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="aktif" value="1" {{ old('aktif', $event?->aktif ?? true) ? 'checked' : '' }}
                           class="w-4 h-4 rounded">
                    <span class="text-sm font-semibold text-gray-700">Tampilkan di website</span>
                </label>
            </div>
        </div>

        <div>
            <label class="text-sm font-semibold text-gray-700 mb-1 block">Deskripsi *</label>
            <textarea name="deskripsi" required rows="4"
                      class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi', $event?->deskripsi) }}</textarea>
            @error('deskripsi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="text-sm font-semibold text-gray-700 mb-1 block">Foto {{ $event ? '(kosongkan jika tidak diganti)' : '' }}</label>
            @if($event?->foto)
                <img src="{{ Storage::url($event->foto) }}" class="h-24 rounded-lg mb-2 object-cover">
            @endif
            <input type="file" name="foto" accept="image/*"
                   class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm">
            @error('foto')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-[#1e3a8a] hover:bg-blue-900 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition">
                {{ $event ? 'Simpan Perubahan' : 'Tambah Event' }}
            </button>
            <a href="{{ route('admin.event.index') }}" class="px-6 py-2.5 rounded-xl text-sm border border-gray-300 text-gray-600 hover:bg-gray-50 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
