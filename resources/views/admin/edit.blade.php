@extends('layouts.admin')
@section('title', 'Edit Data Pendaftaran')

@section('content')
<div class="max-w-3xl">

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.pendaftaran.update', $pendaftaran) }}" method="POST">
        @csrf @method('PUT')

        {{-- A. Data Siswa --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4">
            <h3 class="text-sm font-bold uppercase tracking-wider text-[#1e3a8a] mb-4">Data Siswa</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs text-gray-500 mb-1">Nama Lengkap *</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pendaftaran->nama_lengkap) }}" required
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                        @foreach(['Laki-laki','Perempuan'] as $jk)
                        <option value="{{ $jk }}" {{ $pendaftaran->jenis_kelamin === $jk ? 'selected' : '' }}>{{ $jk }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Agama *</label>
                    <select name="agama" required class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                        @foreach(['Islam','Katolik','Protestan','Hindu','Budha'] as $ag)
                        <option value="{{ $ag }}" {{ $pendaftaran->agama === $ag ? 'selected' : '' }}>{{ $ag }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Tempat Lahir *</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $pendaftaran->tempat_lahir) }}" required
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Tanggal Lahir *</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pendaftaran->tanggal_lahir) }}" required
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">No. HP *</label>
                    <input type="text" name="hp" value="{{ old('hp', $pendaftaran->hp) }}" required
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
            </div>
        </div>

        {{-- B. Alamat --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4">
            <h3 class="text-sm font-bold uppercase tracking-wider text-[#1e3a8a] mb-4">Alamat</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs text-gray-500 mb-1">Alamat *</label>
                    <textarea name="alamat" required rows="2"
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">{{ old('alamat', $pendaftaran->alamat) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">RT</label>
                    <input type="text" name="rt" value="{{ old('rt', $pendaftaran->rt) }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">RW</label>
                    <input type="text" name="rw" value="{{ old('rw', $pendaftaran->rw) }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Kelurahan</label>
                    <input type="text" name="kelurahan" value="{{ old('kelurahan', $pendaftaran->kelurahan) }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Kecamatan</label>
                    <input type="text" name="kecamatan" value="{{ old('kecamatan', $pendaftaran->kecamatan) }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Kota</label>
                    <input type="text" name="kota" value="{{ old('kota', $pendaftaran->kota) }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Provinsi</label>
                    <input type="text" name="provinsi" value="{{ old('provinsi', $pendaftaran->provinsi) }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
            </div>
        </div>

        {{-- C. Pendidikan --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4">
            <h3 class="text-sm font-bold uppercase tracking-wider text-[#1e3a8a] mb-4">Pendidikan</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs text-gray-500 mb-1">Asal Sekolah *</label>
                    <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah', $pendaftaran->asal_sekolah) }}" required
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Program Keahlian *</label>
                    <select name="program_keahlian" required class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                        @foreach(['DKV','TKJ','MPLB','Broadcasting'] as $prodi)
                        <option value="{{ $prodi }}" {{ $pendaftaran->program_keahlian === $prodi ? 'selected' : '' }}>{{ $prodi }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Status *</label>
                    <select name="status" required class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                        @foreach(['pending','diterima','ditolak'] as $s)
                        <option value="{{ $s }}" {{ $pendaftaran->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- D. Orang Tua --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-4">
            <h3 class="text-sm font-bold uppercase tracking-wider text-[#1e3a8a] mb-4">Data Orang Tua / Wali</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Nama Ayah *</label>
                    <input type="text" name="nama_ayah" value="{{ old('nama_ayah', $pendaftaran->nama_ayah) }}" required
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">No. HP Ayah</label>
                    <input type="text" name="telepon_ayah" value="{{ old('telepon_ayah', $pendaftaran->telepon_ayah) }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Nama Ibu *</label>
                    <input type="text" name="nama_ibu" value="{{ old('nama_ibu', $pendaftaran->nama_ibu) }}" required
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">No. HP Ibu</label>
                    <input type="text" name="telepon_ibu" value="{{ old('telepon_ibu', $pendaftaran->telepon_ibu) }}"
                        class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#1e3a8a]">
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-[#1e3a8a] hover:bg-[#3b1d6b] text-white font-bold px-6 py-2.5 rounded-xl transition">Simpan Perubahan</button>
            <a href="{{ route('admin.pendaftaran.show', $pendaftaran) }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold px-6 py-2.5 rounded-xl transition">Batal</a>
        </div>
    </form>
</div>
@endsection
