@extends('layouts.admin')
@section('title', 'Data Pendaftaran PPDB')

@section('content')
    {{-- Stats --}}
    @php
        $total    = $data->total();
        $pending  = App\Models\Pendaftaran::where('status','pending')->count();
        $diterima = App\Models\Pendaftaran::where('status','diterima')->count();
        $ditolak  = App\Models\Pendaftaran::where('status','ditolak')->count();
    @endphp

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-lg font-bold text-gray-700">Data Pendaftaran PPDB</h2>
        @can('export pendaftaran')
        <a href="{{ route('admin.pendaftaran.export', array_filter(request()->only(['search','program','status']))) }}"
           class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
            </svg>
            Export CSV
            @if(request()->hasAny(['search','program','status']))
                <span class="text-xs bg-white/20 px-1.5 py-0.5 rounded">(Filter Aktif)</span>
            @endif
        </a>
        @endcan
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.pendaftaran') }}" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="text-xs text-gray-500 mb-1 block">Cari nama / HP</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama atau HP..."
                   class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="w-44">
            <label class="text-xs text-gray-500 mb-1 block">Program</label>
            <select name="program" class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Program</option>
                @foreach(['DKV','TKJ','MPLB','Broadcasting'] as $p)
                <option value="{{ $p }}" {{ request('program') === $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-40">
            <label class="text-xs text-gray-500 mb-1 block">Status</label>
            <select name="status" class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                @foreach(['pending','diterima','ditolak'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-[#1e3a8a] hover:bg-blue-900 text-white font-bold px-5 py-2 rounded-xl text-sm transition">Cari</button>
        @if(request()->hasAny(['search','program','status']))
        <a href="{{ route('admin.pendaftaran') }}" class="px-4 py-2 text-sm text-gray-500 hover:text-gray-700 border border-gray-300 rounded-xl transition">Reset</a>
        @endif
    </form>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm text-center border border-gray-100">
            <p class="text-3xl font-extrabold text-[#1e3a8a]">{{ $total }}</p>
            <p class="text-sm text-gray-500 mt-1">Total</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm text-center border border-gray-100">
            <p class="text-3xl font-extrabold text-yellow-500">{{ $pending }}</p>
            <p class="text-sm text-gray-500 mt-1">Pending</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm text-center border border-gray-100">
            <p class="text-3xl font-extrabold text-green-600">{{ $diterima }}</p>
            <p class="text-sm text-gray-500 mt-1">Diterima</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm text-center border border-gray-100">
            <p class="text-3xl font-extrabold text-red-500">{{ $ditolak }}</p>
            <p class="text-sm text-gray-500 mt-1">Ditolak</p>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#1e3a8a] text-[#f5c542] uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Program</th>
                        <th class="px-4 py-3">HP</th>
                        <th class="px-4 py-3">Formulir</th>
                        <th class="px-4 py-3">Tgl Daftar</th>
                        <th class="px-4 py-3">Status</th>
                        @can('manage pendaftaran')
                        <th class="px-4 py-3">Aksi</th>
                        @endcan
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($data as $i => $p)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-400">{{ $data->firstItem() + $i }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $p->nama_lengkap }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">{{ $p->program_keahlian }}</span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $p->hp }}</td>
                        <td class="px-4 py-3">
                            @if($p->file_formulir)
                                <a href="{{ Storage::url($p->file_formulir) }}" target="_blank"
                                   class="inline-flex items-center gap-1 text-[#1e3a8a] font-semibold hover:underline text-xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                    </svg>
                                    Lihat
                                </a>
                            @else
                                <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ $p->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            @php
                                $badge = match($p->status) {
                                    'diterima' => 'bg-green-100 text-green-700',
                                    'ditolak'  => 'bg-red-100 text-red-700',
                                    default    => 'bg-yellow-100 text-yellow-700',
                                };
                            @endphp
                            <span class="px-2 py-1 rounded-full text-xs font-bold {{ $badge }}">{{ ucfirst($p->status) }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @can('manage pendaftaran')
                            <div class="flex gap-1 flex-wrap">
                                {{-- Ubah Status --}}
                                <form action="{{ route('admin.pendaftaran.status', $p) }}" method="POST" class="flex gap-1">
                                    @csrf @method('PATCH')
                                    <select name="status" class="text-xs border border-gray-200 rounded-lg px-2 py-1 focus:outline-none">
                                        <option value="pending"  {{ $p->status === 'pending'  ? 'selected' : '' }}>Pending</option>
                                        <option value="diterima" {{ $p->status === 'diterima' ? 'selected' : '' }}>Diterima</option>
                                        <option value="ditolak"  {{ $p->status === 'ditolak'  ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                    <button type="submit" class="text-xs bg-[#1e3a8a] text-white px-3 py-1 rounded-lg hover:bg-[#3b1d6b] transition">Simpan</button>
                                </form>
                                {{-- Detail --}}
                                <a href="{{ route('admin.pendaftaran.show', $p) }}"
                                   class="text-xs bg-[#1e3a8a] hover:bg-blue-900 text-white font-bold px-3 py-1 rounded-lg transition">Detail</a>
                                {{-- Edit --}}
                                <a href="{{ route('admin.pendaftaran.edit', $p) }}"
                                   class="text-xs bg-yellow-400 hover:bg-yellow-500 text-white font-bold px-3 py-1 rounded-lg transition">Edit</a>
                                {{-- Hapus --}}
                                <form action="{{ route('admin.pendaftaran.destroy', $p) }}" method="POST"
                                      onsubmit="return confirm('Hapus data {{ $p->nama_lengkap }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs bg-red-500 hover:bg-red-600 text-white font-bold px-3 py-1 rounded-lg transition">Hapus</button>
                                </form>
                            </div>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ Auth::guard('admin')->user()->can('manage pendaftaran') ? 8 : 7 }}" class="px-4 py-10 text-center text-gray-400">Belum ada data pendaftaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($data->hasPages())
        <div class="px-4 py-4 border-t border-gray-100">
            {{ $data->links() }}
        </div>
        @endif
    </div>
@endsection
