@extends('layouts.admin')
@section('title', 'Data Event')

@section('content')
@if(session('success'))
    <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">{{ session('success') }}</div>
@endif

<div class="flex justify-between items-center mb-6">
    <h2 class="text-lg font-bold text-gray-700">Daftar Event</h2>
    <a href="{{ route('admin.event.create') }}"
       class="bg-[#1e3a8a] hover:bg-blue-900 text-white text-sm font-bold px-4 py-2 rounded-xl transition">
        + Tambah Event
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-[#1e3a8a] text-[#f5c542] text-xs uppercase">
            <tr>
                <th class="px-4 py-3">Judul</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Level</th>
                <th class="px-4 py-3">Tahun</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($events as $e)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-semibold text-gray-800 max-w-xs truncate">{{ $e->judul }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $e->kategori === 'Prestasi' ? 'bg-yellow-100 text-yellow-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ $e->kategori }}
                    </span>
                </td>
                <td class="px-4 py-3 text-gray-500">{{ $e->level ?? '—' }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $e->tahun ?? '—' }}</td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-bold {{ $e->aktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $e->aktif ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('admin.event.edit', $e) }}"
                       class="text-xs bg-yellow-400 hover:bg-yellow-500 text-white font-bold px-3 py-1 rounded-lg">Edit</a>
                    <form action="{{ route('admin.event.destroy', $e) }}" method="POST"
                          onsubmit="return confirm('Hapus event ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs bg-red-500 hover:bg-red-600 text-white font-bold px-3 py-1 rounded-lg">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-10 text-center text-gray-400">Belum ada event.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($events->hasPages())
    <div class="px-4 py-4 border-t border-gray-100">{{ $events->links() }}</div>
    @endif
</div>
@endsection
