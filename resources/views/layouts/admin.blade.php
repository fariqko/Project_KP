<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — SMKS CIM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

{{-- Sidebar --}}
<div class="flex min-h-screen">
    <aside class="w-64 bg-[#1e3a8a] text-white flex flex-col shrink-0">
        <div class="p-6 border-b border-white/20">
            <p class="font-bold text-lg leading-tight">SMKS CIM</p>
            <p class="text-xs text-[#f5c542] mt-1">{{ Auth::guard('admin')->user()->hasRole('admin') ? 'Panel Admin' : 'Panel Kepala Sekolah' }}</p>
        </div>

        <nav class="flex-1 p-4 space-y-1 text-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }} transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            <a href="{{ route('admin.pendaftaran') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('admin.pendaftaran*') ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }} transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Data Pendaftaran
            </a>

            @can('manage cms')
            <div class="pt-3 pb-1">
                <p class="px-4 text-[10px] uppercase tracking-widest text-white/40 font-bold">Kelola Konten</p>
            </div>

            @foreach ([
                'home'      => 'Beranda',
                'profil'    => 'Profil Sekolah',
                'program'   => 'Program Keahlian',
                'kesiswaan' => 'Kesiswaan',
                'kontak'    => 'Kontak',
                'footer'    => 'Footer',
            ] as $slug => $label)
            <a href="{{ route('admin.cms.edit', $slug) }}"
               class="flex items-center gap-3 px-4 py-2 rounded-lg {{ request()->is("admin/cms/{$slug}") ? 'bg-white/20 font-semibold' : 'hover:bg-white/10' }} transition text-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-[#f5c542]"></span>
                {{ $label }}
            </a>
            @endforeach
            @endcan
        </nav>

        <div class="p-4 border-t border-white/20">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/10 transition text-sm text-red-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 overflow-auto">
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between">
            <h1 class="text-lg font-bold text-gray-800">@yield('title', 'Dashboard')</h1>
            <div class="flex items-center gap-3">
                @hasrole('kepsek')
                <span class="text-xs bg-amber-100 text-amber-700 font-semibold px-2.5 py-1 rounded-full">Kepala Sekolah</span>
                @endhasrole
                <span class="text-sm text-gray-500">{{ Auth::guard('admin')->user()->username }}</span>
            </div>
        </header>

        <div class="p-8">
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

</body>
</html>
