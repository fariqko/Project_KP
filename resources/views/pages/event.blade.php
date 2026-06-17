@extends('layouts.app')
@section('title', 'Event - SMKS Cipta Insani Mandiri')
@section('description', 'Prestasi dan kegiatan SMKS Cipta Insani Mandiri.')

@section('content')
{{-- Hero --}}
<section class="relative bg-[#1e3a8a] text-white py-14 md:py-24 overflow-hidden">
    <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 60% -10%, #f5c542 0%, transparent 60%);"></div>
    <div class="container relative mx-auto px-4 md:px-6 text-center z-10">
        <span class="inline-block rounded-full bg-[#f5c542]/20 px-4 py-1.5 text-xs font-extrabold uppercase tracking-widest text-[#f5c542] mb-6 border border-[#f5c542]/30">🏆 Event & Aktivitas</span>
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-4 text-[#f5c542]">Event Sekolah</h1>
        <p class="text-base md:text-xl text-gray-200 max-w-2xl mx-auto font-light leading-relaxed">
            Prestasi membanggakan dan berbagai kegiatan yang menunjang pengembangan karakter serta kreativitas siswa SMKS CIM.
        </p>
    </div>
</section>

{{-- Tab Switcher --}}
<section class="py-10 md:py-20 bg-white">
    <div class="container mx-auto px-4 md:px-6">
        <div class="flex justify-center mb-8 md:mb-14">
            <div class="inline-flex bg-gray-100 rounded-full p-1.5 shadow-inner">
                <button onclick="switchTab('prestasi')" id="tab-btn-prestasi"
                    class="tab-btn px-5 sm:px-8 py-2.5 sm:py-3 rounded-full text-xs sm:text-sm font-bold transition-all duration-300 bg-[#1e3a8a] text-white shadow-md">
                    🏆 Prestasi
                </button>
                <button onclick="switchTab('kegiatan')" id="tab-btn-kegiatan"
                    class="tab-btn px-5 sm:px-8 py-2.5 sm:py-3 rounded-full text-xs sm:text-sm font-bold transition-all duration-300 text-gray-500 hover:text-[#1e3a8a]">
                    📅 Kegiatan
                </button>
            </div>
        </div>

        {{-- TAB: PRESTASI --}}
        <div id="tab-prestasi" class="tab-content">
            @if($prestasi->isEmpty())
                <p class="text-center text-gray-400 py-16">Belum ada data prestasi.</p>
            @else
                <div class="grid gap-5 md:gap-8 md:grid-cols-3">
                    @foreach($prestasi as $p)
                    <div class="bg-white p-5 md:p-8 rounded-2xl shadow-sm border-l-4 border-[#f5c542] hover:shadow-xl transition-all duration-300 group relative overflow-hidden">
                        @if($p->tahun)
                        <div class="absolute top-0 right-0 bg-[#1e3a8a] text-white text-xs font-bold px-3 py-1 rounded-bl-lg">{{ $p->tahun }}</div>
                        @endif
                        @if($p->foto)
                            <img src="{{ Storage::url($p->foto) }}" alt="{{ $p->judul }}" loading="lazy" class="w-full h-40 object-cover rounded-xl mb-4">
                        @else
                            <div class="text-4xl mb-4">🏆</div>
                        @endif
                        <h3 class="text-lg font-bold text-[#1e3a8a] mb-2 group-hover:text-[#f59e0b] transition-colors duration-300">{{ $p->judul }}</h3>
                        <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ $p->deskripsi }}</p>
                        @if($p->level)
                        <span class="inline-block text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full
                            {{ $p->level === 'Internasional' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-[#1e3a8a]' }}">
                            {{ $p->level }}
                        </span>
                        @endif
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- TAB: KEGIATAN --}}
        <div id="tab-kegiatan" class="tab-content hidden">
            @if($kegiatan->isEmpty())
                <p class="text-center text-gray-400 py-16">Belum ada data kegiatan.</p>
            @else
                <div class="grid gap-5 md:gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach($kegiatan as $k)
                    <div class="bg-gray-50 rounded-2xl overflow-hidden border border-gray-100 hover:border-[#f5c542]/50 hover:shadow-lg transition-all duration-300 group">
                        @if($k->foto)
                            <img src="{{ Storage::url($k->foto) }}" alt="{{ $k->judul }}" loading="lazy" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                        @endif
                        <div class="p-5">
                            <div class="flex items-center gap-2 mb-2">
                                @if($k->tahun)
                                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-[#1e3a8a]/10 text-[#1e3a8a]">{{ $k->tahun }}</span>
                                @endif
                                @if($k->level)
                                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-700">{{ $k->level }}</span>
                                @endif
                            </div>
                            <h3 class="text-base font-bold text-[#1e3a8a] mb-2 group-hover:text-[#f59e0b] transition-colors">{{ $k->judul }}</h3>
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $k->deskripsi }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-10 md:py-16 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="rounded-3xl bg-[#1e3a8a] p-10 md:p-16 text-center shadow-2xl relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-[#f5c542] rounded-full opacity-20 blur-3xl"></div>
            <h2 class="text-2xl md:text-4xl font-bold text-white relative z-10">Jadilah Bagian Dari Kami! 🎉</h2>
            <p class="mt-3 md:mt-4 text-gray-300 max-w-2xl mx-auto relative z-10 text-sm md:text-lg">Bergabunglah dengan SMKS CIM dan raih prestasi terbaikmu melalui pendidikan berkualitas.</p>
            <a href="{{ route('ppdb') }}" class="mt-6 md:mt-8 inline-block bg-[#f5c542] hover:bg-[#eab308] text-[#1e3a8a] font-extrabold px-8 md:px-10 py-3 md:py-4 rounded-full shadow-lg transition transform hover:scale-105 relative z-10 text-base md:text-lg">
                Daftar Sekarang
            </a>
        </div>
    </div>
</section>

<script>
    function switchTab(tab) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-[#1e3a8a]', 'text-white', 'shadow-md');
            btn.classList.add('text-gray-500');
        });
        document.getElementById('tab-' + tab).classList.remove('hidden');
        const activeBtn = document.getElementById('tab-btn-' + tab);
        activeBtn.classList.add('bg-[#1e3a8a]', 'text-white', 'shadow-md');
        activeBtn.classList.remove('text-gray-500');
    }
</script>
@endsection
