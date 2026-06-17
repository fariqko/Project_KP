@extends('layouts.app')
@section('title', 'Galeri - SMKS Cipta Insani Mandiri')

@section('content')
<x-page-hero title="Galeri Foto" subtitle="Dokumentasi kegiatan dan momen berharga SMKS Cipta Insani Mandiri" />

<section class="section">
    <div class="container mx-auto px-4">

        @if($galeris->isEmpty())
            <p class="text-center text-gray-400 py-16">Belum ada foto di galeri.</p>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 md:gap-4">
                @foreach($galeris as $g)
                <div class="group relative aspect-square rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer"
                     onclick="openLightbox('{{ Storage::url($g->foto) }}', '{{ $g->judul }}')">
                    <img src="{{ Storage::url($g->foto) }}" alt="{{ $g->judul }}" loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-3">
                        <div>
                            <p class="text-white text-sm font-bold">{{ $g->judul }}</p>
                            <p class="text-gray-300 text-xs">{{ $g->kategori }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if($galeris->hasPages())
            <div class="mt-8">{{ $galeris->links() }}</div>
            @endif
        @endif
    </div>
</section>

{{-- Lightbox --}}
<div id="lightbox" class="fixed inset-0 z-50 bg-black/90 hidden items-center justify-center p-4" onclick="closeLightbox()">
    <button class="absolute top-4 right-4 text-white text-3xl font-bold hover:text-gray-300">&times;</button>
    <div onclick="event.stopPropagation()" class="max-w-4xl w-full text-center">
        <img id="lightbox-img" src="" alt="" class="max-h-[80vh] mx-auto rounded-xl object-contain">
        <p id="lightbox-caption" class="text-white mt-3 text-sm font-semibold"></p>
    </div>
</div>

<script>
    function openLightbox(src, caption) {
        document.getElementById('lightbox-img').src = src;
        document.getElementById('lightbox-caption').textContent = caption;
        const lb = document.getElementById('lightbox');
        lb.classList.remove('hidden');
        lb.classList.add('flex');
    }
    function closeLightbox() {
        const lb = document.getElementById('lightbox');
        lb.classList.add('hidden');
        lb.classList.remove('flex');
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
</script>
@endsection
