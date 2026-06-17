@extends('layouts.app')
@section('title', 'Profil Sekolah - SMKS Cipta Insani Mandiri')
@section('description', 'Visi, misi, dan keunggulan pendidikan SMKS Cipta Insani Mandiri Depok.')

@php $c = \App\Models\PageContent::getPage('profil'); @endphp

@section('content')
{{-- 1. Hero Profil --}}
<section class="relative bg-[#1e3a8a] text-white py-14 md:py-24 overflow-hidden">
    <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 30% 50%, #f5c542 0%, transparent 50%);"></div>
    <div class="container relative mx-auto px-4 md:px-6 text-center z-10">
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-[#f5c542]">Profil Sekolah</h1>
        <p class="mt-6 text-lg md:text-xl text-gray-300 max-w-3xl mx-auto font-light">
            Mengenal lebih dekat institusi pendidikan yang berdedikasi mencetak generasi Kreatif, Santun, dan Berkarakter.
        </p>
    </div>
</section>

{{-- 2. Visi & Misi --}}
<section class="py-14 md:py-24 bg-white">
    <div class="container mx-auto px-4 md:px-6">
        <div class="grid gap-10 md:gap-16 md:grid-cols-2 items-center">
            <div class="relative group">
                <div class="absolute -inset-4 bg-[#f5c542]/20 rounded-3xl transform -rotate-2 group-hover:rotate-0 transition duration-500"></div>
                <img src="{{ asset('images/sekolah.png') }}" alt="Aktivitas Siswa CIM" loading="lazy" class="relative rounded-2xl shadow-xl w-full h-auto object-cover">
            </div>

            <div class="space-y-10">
                <div>
                    <span class="text-[#f5c542] font-bold tracking-widest uppercase text-xl border-b-2 border-[#f5c542] pb-1">Visi</span>
                    <h2 class="mt-4 text-3xl font-extrabold text-[#1e3a8a] leading-tight italic">
                        "{{ $c['visi'] ?? '' }}"
                    </h2>
                </div>

                <div>
                    <span class="text-[#f5c542] font-bold tracking-widest uppercase text-xl border-b-2 border-[#f5c542] pb-1">Misi</span>
                    <ul class="mt-6 space-y-4">
                        @foreach ([1, 2, 3] as $i)
                        @if(!empty($c["misi_{$i}"]))
                            <li class="flex gap-4 items-start group">
                                <span class="flex-shrink-0 w-6 h-6 rounded-full bg-[#1e3a8a] text-[#f5c542] flex items-center justify-center text-xs group-hover:scale-110 transition">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                </span>
                                <span class="text-gray-700 leading-relaxed font-medium">{{ $c["misi_{$i}"] }}</span>
                            </li>
                        @endif
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. Keunggulan --}}
<section class="py-14 md:py-24 bg-[#1e3a8a]">
    <div class="container mx-auto px-4 md:px-6 text-center text-white">
        <h2 class="text-2xl md:text-4xl font-extrabold mb-8 md:mb-12 text-white">Keunggulan <span class="text-[#f5c542]">CIM School</span></h2>
        
        <div class="grid gap-4 md:gap-6 sm:grid-cols-2 md:grid-cols-3">
            @foreach (range(1, 6) as $i)
            @if(!empty($c["keunggulan_{$i}_title"]))
                <div class="bg-white/10 backdrop-blur-md p-5 md:p-8 rounded-2xl border border-white/20 hover:bg-white/20 transition group">
                    <h3 class="text-xl font-bold text-[#f5c542] mb-3">{{ $c["keunggulan_{$i}_title"] }}</h3>
                    <p class="text-gray-200 text-sm leading-relaxed">{{ $c["keunggulan_{$i}_desc"] ?? '' }}</p>
                </div>
            @endif
            @endforeach
        </div>
    </div>
</section>

@endsection