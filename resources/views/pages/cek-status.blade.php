@extends('layouts.app')
@section('title', 'Cek Status Pendaftaran — SMKS CIM')
@section('description', 'Cek status penerimaan PPDB SMKS Cipta Insani Mandiri secara online.')

@section('content')
<x-page-hero title="Cek Status Pendaftaran" subtitle="Daftar seluruh pendaftar PPDB — diurutkan berdasarkan status penerimaan" />

<section class="section">
    <div class="max-w-5xl mx-auto">

        {{-- Search Form --}}
        <div class="card p-5 mb-8 shadow-sm">
            <form method="GET" action="{{ route('cek-status') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                        </svg>
                    </span>
                    <input
                        type="text"
                        name="nama"
                        id="input-nama"
                        value="{{ request('nama') }}"
                        placeholder="Cari nama lengkap pendaftar..."
                        class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition"
                        autocomplete="off"
                    >
                </div>
                <button type="submit" id="btn-cari" class="btn-primary px-6 py-2.5 text-sm whitespace-nowrap flex items-center gap-2 justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                    </svg>
                    Cari
                </button>
                @if(request()->filled('nama'))
                    <a href="{{ route('cek-status') }}" id="btn-reset" class="btn-outline px-5 py-2.5 text-sm whitespace-nowrap flex items-center gap-2 justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                        </svg>
                        Reset
                    </a>
                @endif
            </form>
        </div>


        {{-- Info bar --}}
        <div class="flex items-center justify-between mb-4 px-1">
            <p class="text-sm text-gray-500">
                @if(request()->filled('nama'))
                    Hasil pencarian untuk <span class="font-semibold text-primary">"{{ request('nama') }}"</span>
                    — ditemukan <span class="font-semibold">{{ $pendaftarans->total() }}</span> data
                @else
                    Menampilkan <span class="font-semibold">{{ $pendaftarans->total() }}</span> pendaftar
                @endif
            </p>
            <p class="text-xs text-gray-400">Halaman {{ $pendaftarans->currentPage() }} dari {{ $pendaftarans->lastPage() }}</p>
        </div>

        {{-- Table --}}
        <div class="card overflow-hidden shadow-sm">
            @if($pendaftarans->count() > 0)
                {{-- Desktop Table --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-primary text-white text-left">
                                <th class="px-5 py-3.5 font-semibold w-8">#</th>
                                <th class="px-5 py-3.5 font-semibold">Nama Lengkap & Detail Kelulusan</th>
                                <th class="px-5 py-3.5 font-semibold">Program Keahlian</th>
                                <th class="px-5 py-3.5 font-semibold">Tanggal Daftar</th>
                                <th class="px-5 py-3.5 font-semibold text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @php $currentStatus = null; @endphp
                            @foreach($pendaftarans as $index => $p)
                                @php
                                    $badgeClass = match($p->status) {
                                        'diterima' => 'bg-green-100 text-green-700 border border-green-200',
                                        'ditolak'  => 'bg-red-100 text-red-700 border border-red-200',
                                        default    => 'bg-yellow-100 text-yellow-700 border border-yellow-200',
                                    };
                                    $icon = match($p->status) {
                                        'diterima' => '✅',
                                        'ditolak'  => '❌',
                                        default    => '⏳',
                                    };
                                    $rowClass = $loop->even ? 'bg-gray-50/60' : 'bg-white';

                                    // Separator antar grup status
                                    $isNewGroup = $currentStatus !== $p->status;
                                    $currentStatus = $p->status;
                                    $groupHeader = match($p->status) {
                                        'diterima' => ['label' => '✅ Diterima', 'bg' => 'bg-green-50', 'text' => 'text-green-700'],
                                        'ditolak'  => ['label' => '❌ Ditolak',  'bg' => 'bg-red-50',   'text' => 'text-red-700'],
                                        default    => ['label' => '⏳ Pending',  'bg' => 'bg-yellow-50','text' => 'text-yellow-700'],
                                    };
                                @endphp

                                {{-- Group header separator --}}
                                @if($isNewGroup)
                                <tr class="{{ $groupHeader['bg'] }}">
                                    <td colspan="5" class="px-5 py-2 text-xs font-bold {{ $groupHeader['text'] }} uppercase tracking-wider">
                                        {{ $groupHeader['label'] }}
                                    </td>
                                </tr>
                                @endif

                                <tr class="{{ $rowClass }} hover:bg-primary/5 transition-colors duration-150">
                                    <td class="px-5 py-4 text-gray-400 font-mono text-xs">
                                        {{ ($pendaftarans->currentPage() - 1) * $pendaftarans->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="px-5 py-4 text-left">
                                        <span class="font-semibold text-gray-800 block text-base">{{ $p->nama_lengkap }}</span>
                                        <!-- <div class="mt-2 text-xs leading-relaxed max-w-xl">
                                            @if($p->status === 'diterima')
                                                <div class="p-2.5 bg-green-50 text-green-800 border border-green-100 rounded-lg">
                                                    <strong>🎉 Selamat!</strong> Anda dinyatakan <strong>Diterima</strong> sebagai calon siswa SMKS Cipta Insani Mandiri untuk Program Keahlian <strong>{{ $p->program_keahlian }}</strong>. Silakan segera melakukan daftar ulang dengan menghubungi panitia PPDB.
                                                </div>
                                            @elseif($p->status === 'ditolak')
                                                <div class="p-2.5 bg-red-50 text-red-800 border border-red-100 rounded-lg">
                                                    <strong>🙏 Mohon Maaf,</strong> pendaftaran Anda saat ini belum dapat disetujui untuk gelombang ini. Terima kasih banyak atas minat Anda untuk bergabung bersama kami. Tetap semangat!
                                                </div>
                                            @else
                                                <div class="p-2.5 bg-yellow-50 text-yellow-800 border border-yellow-100 rounded-lg">
                                                    <strong>⏳ Berkas Sedang Ditinjau.</strong> Pendaftaran Anda berstatus <strong>Pending</strong>. Panitia PPDB sedang memverifikasi data Anda. Harap periksa halaman ini secara berkala atau hubungi kontak kami jika ada pertanyaan.
                                                </div>
                                            @endif
                                        </div> -->
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-primary/10 text-primary text-xs font-semibold">
                                            {{ $p->program_keahlian }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-gray-600">
                                        {{ $p->created_at->format('d M Y') }}
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold {{ $badgeClass }}">
                                            {{ $icon }} {{ ucfirst($p->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="md:hidden divide-y divide-gray-100">
                    @php $currentStatusMobile = null; @endphp
                    @foreach($pendaftarans as $p)
                        @php
                            $badgeClass = match($p->status) {
                                'diterima' => 'bg-green-100 text-green-700 border border-green-200',
                                'ditolak'  => 'bg-red-100 text-red-700 border border-red-200',
                                default    => 'bg-yellow-100 text-yellow-700 border border-yellow-200',
                            };
                            $icon = match($p->status) {
                                'diterima' => '✅',
                                'ditolak'  => '❌',
                                default    => '⏳',
                            };
                            $isNewGroupMobile = $currentStatusMobile !== $p->status;
                            $currentStatusMobile = $p->status;
                            $groupHeaderMobile = match($p->status) {
                                'diterima' => ['label' => '✅ Diterima', 'bg' => 'bg-green-50 border-green-100', 'text' => 'text-green-700'],
                                'ditolak'  => ['label' => '❌ Ditolak',  'bg' => 'bg-red-50 border-red-100',   'text' => 'text-red-700'],
                                default    => ['label' => '⏳ Pending',  'bg' => 'bg-yellow-50 border-yellow-100','text' => 'text-yellow-700'],
                            };
                        @endphp

                        {{-- Mobile group separator --}}
                        @if($isNewGroupMobile)
                        <div class="px-4 py-2 {{ $groupHeaderMobile['bg'] }} border-t-2 border-b border-gray-100">
                            <span class="text-xs font-bold {{ $groupHeaderMobile['text'] }} uppercase tracking-wider">{{ $groupHeaderMobile['label'] }}</span>
                        </div>
                        @endif

                        <div class="p-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-gray-800 text-sm text-left">{{ $p->nama_lengkap }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5 text-left">{{ $p->created_at->format('d M Y') }}</p>
                                </div>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold {{ $badgeClass }} flex-shrink-0">
                                    {{ $icon }} {{ ucfirst($p->status) }}
                                </span>
                            </div>
                            <div class="mt-2 text-left">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-primary/10 text-primary text-xs font-semibold">
                                    {{ $p->program_keahlian }}
                                </span>
                            </div>

                            {{-- Mobile Detail --}}
                            <div class="mt-3 text-xs leading-relaxed text-left">
                                @if($p->status === 'diterima')
                                    <div class="p-2.5 bg-green-50 text-green-800 border border-green-100 rounded-lg">
                                        <strong>🎉 Selamat!</strong> Anda dinyatakan <strong>Diterima</strong> untuk Program Keahlian <strong>{{ $p->program_keahlian }}</strong>. Silakan segera daftar ulang dengan menghubungi panitia PPDB.
                                    </div>
                                @elseif($p->status === 'ditolak')
                                    <div class="p-2.5 bg-red-50 text-red-800 border border-red-100 rounded-lg">
                                        <strong>🙏 Mohon Maaf,</strong> pendaftaran Anda saat ini belum dapat disetujui. Tetap semangat!
                                    </div>
                                @else
                                    <div class="p-2.5 bg-yellow-50 text-yellow-800 border border-yellow-100 rounded-lg">
                                        <strong>⏳ Berkas Ditinjau.</strong> Status pendaftaran Anda saat ini adalah <strong>Pending</strong>. Harap periksa berkala.
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

            @else
                {{-- Empty State --}}
                <div class="flex flex-col items-center justify-center py-20 text-center px-6">
                    <div class="w-20 h-20 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                        </svg>
                    </div>
                    <p class="font-semibold text-gray-700 text-lg">Tidak ditemukan</p>
                    @if(request()->filled('nama'))
                        <p class="text-sm text-gray-400 mt-1">Nama <strong class="text-gray-600">"{{ request('nama') }}"</strong> tidak ada dalam daftar pendaftar.</p>
                        <p class="text-sm text-gray-400 mt-1">Pastikan penulisan nama sudah benar.</p>
                    @else
                        <p class="text-sm text-gray-400 mt-1">Belum ada data pendaftaran yang masuk.</p>
                    @endif
                </div>
            @endif
        </div>

        {{-- Pagination --}}
        @if($pendaftarans->hasPages())
            <div class="mt-6 flex justify-center">
                {{ $pendaftarans->links() }}
            </div>
        @endif

        {{-- Footer note --}}
        <p class="text-center text-sm text-gray-500 mt-8">
            Butuh bantuan? Hubungi kami di halaman
            <a href="{{ route('kontak') }}" class="text-primary font-semibold hover:underline">Kontak</a>.
        </p>

    </div>
</section>
@endsection
