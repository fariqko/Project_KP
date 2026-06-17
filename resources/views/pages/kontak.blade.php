@extends('layouts.app')
@section('title', 'Kontak')
@section('description', 'Hubungi SMKS Cipta Insani Mandiri di Beji, Depok.')

@php $c = \App\Models\PageContent::getPage('kontak'); @endphp

@section('content')
<section class="relative bg-[#1e3a8a] text-white py-14 md:py-24 overflow-hidden">
    <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 50% -20%, #f5c542 0%, transparent 70%);"></div>
    <div class="container relative mx-auto px-4 md:px-6 text-center z-10">
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-4 text-white">Kontak Kami</h1>
        <p class="text-lg md:text-xl text-gray-200 max-w-2xl mx-auto font-light leading-relaxed">
            Kunjungi atau hubungi kami — kami siap menjawab pertanyaan Anda.
        </p>
    </div>
</section>
<section class="py-14 md:py-24">
    <div class="container mx-auto px-4 md:px-6 grid gap-6 md:gap-10 lg:grid-cols-2">
        <div class="space-y-5">
            @foreach ([
                ['📍', 'Alamat',    $c['alamat']    ?? 'Jl. Curugan No 94 RT 06/12 Tanah Baru, Beji, Kota Depok'],
                ['📞', 'Telepon',   $c['telepon']   ?? '0878-0457-1991'],
                ['✉️', 'Email',     $c['email']     ?? 'info@smkcim.sch.id'],
                ['📷', 'Instagram', $c['instagram'] ?? '@smkcimdepok'],
            ] as [$icon, $label, $value])
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm hover:shadow-md hover:border-[#f5c542]/50 transition-all duration-300">
                    <p class="text-xs uppercase tracking-wider font-bold text-[#1e3a8a] flex items-center gap-2">
                        <span>{{ $icon }}</span> {{ $label }}
                    </p>
                    <p class="mt-2 text-gray-700 font-medium">{{ $value }}</p>
                </div>
            @endforeach

            <a href="https://wa.me/{{ $c['whatsapp'] ?? '6287804571991' }}" target="_blank"
               class="flex items-center justify-center gap-3 bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-6 rounded-2xl shadow-sm transition-all duration-300 hover:-translate-y-0.5">
                <img src="{{ asset('images/WhatsApp_icon.png') }}" alt="WhatsApp" class="w-5 h-5">
                Chat via WhatsApp
            </a>
        </div>
        <div class="rounded-2xl border border-gray-100 bg-white p-2 shadow-sm overflow-hidden">
            <iframe
                src="{{ $c['maps_embed'] ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.1778224239856!2d106.7965392760229!3d-6.371028893619143!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ef9b21d690a1%3A0x487b90edfe5abfd1!2sSMK%20Cipta%20Insani%20Mandiri!5e0!3m2!1sid!2sid!4v1778122828805!5m2!1sid!2sid' }}"
                class="w-full h-[300px] md:h-[450px] rounded-xl"
                style="border:0" allowfullscreen loading="lazy"></iframe>
        </div>
    </div>
</section>
@endsection
