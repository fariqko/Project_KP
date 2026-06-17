@extends('layouts.admin')
@section('title', 'Galeri Foto')

@section('content')
@if(session('success'))
    <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">{{ session('success') }}</div>
@endif

{{-- Form Upload --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
    <h2 class="font-bold text-gray-800 mb-4">Upload Foto Baru</h2>
    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap gap-3 items-end">
        @csrf
        <div class="flex-1 min-w-48">
            <label class="text-xs text-gray-500 mb-1 block">Judul Foto</label>
            <input type="text" name="judul" required placeholder="Contoh: Lomba DKV 2025"
                   class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="w-40">
            <label class="text-xs text-gray-500 mb-1 block">Kategori</label>
            <input type="text" name="kategori" placeholder="Umum / Prestasi / ..."
                   class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" value="Umum">
        </div>
        <div class="flex-1 min-w-48">
            <label class="text-xs text-gray-500 mb-1 block">File Foto (maks 2MB)</label>
            <input type="file" name="foto" accept="image/*" required
                   class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm">
        </div>
        <button type="submit" class="bg-[#1e3a8a] hover:bg-blue-900 text-white font-bold px-5 py-2 rounded-xl text-sm transition">
            Upload
        </button>
    </form>
    @error('foto')<p class="text-red-500 text-xs mt-2">{{ $message }}</p>@enderror
</div>

{{-- Grid Foto --}}
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
    @forelse($galeris as $g)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden group">
        <div class="relative aspect-square overflow-hidden">
            <img src="{{ Storage::url($g->foto) }}" alt="{{ $g->judul }}" loading="lazy"
                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        </div>
        <div class="p-2">
            <p class="text-xs font-semibold text-gray-700 truncate">{{ $g->judul }}</p>
            <p class="text-xs text-gray-400">{{ $g->kategori }}</p>
            <form action="{{ route('admin.galeri.destroy', $g) }}" method="POST" class="mt-2"
                  onsubmit="return confirm('Hapus foto ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-semibold">Hapus</button>
            </form>
        </div>
    </div>
    @empty
    <div class="col-span-full py-10 text-center text-gray-400 text-sm">Belum ada foto. Upload foto pertama!</div>
    @endforelse
</div>

@if($galeris->hasPages())
<div class="mt-6">{{ $galeris->links() }}</div>
@endif
@endsection
