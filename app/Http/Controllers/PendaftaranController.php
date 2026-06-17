<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'    => 'required|string|max:255',
            'nama_panggilan'  => 'nullable|string|max:100',
            'jenis_kelamin'   => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir'    => 'required|string|max:100',
            'tanggal_lahir'   => 'required|date',
            'agama'           => 'required|in:Islam,Katolik,Hindu,Budha,Protestan',
            'bahasa_sehari_hari' => 'nullable|string|max:50',
            'alamat'          => 'required|string',
            'rt'              => 'nullable|string|max:5',
            'rw'              => 'nullable|string|max:5',
            'kelurahan'       => 'nullable|string|max:100',
            'kecamatan'       => 'nullable|string|max:100',
            'kota'            => 'nullable|string|max:100',
            'provinsi'        => 'nullable|string|max:100',
            'kode_pos'        => 'nullable|string|max:10',
            'telepon_rumah'   => 'nullable|digits_between:7,15',
            'hp'              => 'required|digits_between:10,15',
            'asal_sekolah'    => 'required|string|max:255',
            'nomor_ijazah'    => 'nullable|string|max:100',
            'nomor_skhun'     => 'nullable|string|max:100',
            'nama_ayah'       => 'required|string|max:255',
            'pekerjaan_ayah'  => 'nullable|string|max:100',
            'penghasilan_ayah'=> 'nullable|string|max:50',
            'telepon_ayah'    => 'nullable|string|max:20',
            'nama_ibu'        => 'required|string|max:255',
            'pekerjaan_ibu'   => 'nullable|string|max:100',
            'penghasilan_ibu' => 'nullable|string|max:50',
            'telepon_ibu'     => 'nullable|string|max:20',
            'program_keahlian'=> 'required|in:DKV,TKJ,MPLB,Broadcasting',
        ]);

        Pendaftaran::create($validated);

        return redirect()->route('ppdb')->with('success', 'Pendaftaran berhasil dikirim! Panitia akan menghubungi Anda segera.');
    }

    public function uploadFormulir(Request $request)
    {
        $request->validate([
            'nama_lengkap'    => 'required|string|max:255',
            'jenis_kelamin'   => 'required|in:Laki-laki,Perempuan',
            'agama'           => 'required|in:Islam,Katolik,Protestan,Hindu,Budha',
            'tempat_lahir'    => 'required|string|max:100',
            'tanggal_lahir'   => 'required|date',
            'hp'              => 'required|digits_between:10,15',
            'alamat'          => 'required|string',
            'asal_sekolah'    => 'required|string|max:255',
            'program_keahlian'=> 'required|in:DKV,TKJ,MPLB,Broadcasting',
            'nama_ayah'       => 'required|string|max:255',
            'nama_ibu'        => 'required|string|max:255',
            'file_formulir'   => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        $path = $request->file('file_formulir')->store('formulir', 'public');

        Pendaftaran::create([
            'nama_lengkap'    => $request->nama_lengkap,
            'jenis_kelamin'   => $request->jenis_kelamin,
            'agama'           => $request->agama,
            'tempat_lahir'    => $request->tempat_lahir,
            'tanggal_lahir'   => $request->tanggal_lahir,
            'hp'              => $request->hp,
            'alamat'          => $request->alamat,
            'kelurahan'       => $request->kelurahan,
            'kecamatan'       => $request->kecamatan,
            'kota'            => $request->kota,
            'provinsi'        => $request->provinsi,
            'asal_sekolah'    => $request->asal_sekolah,
            'program_keahlian'=> $request->program_keahlian,
            'nama_ayah'       => $request->nama_ayah,
            'telepon_ayah'    => $request->telepon_ayah,
            'nama_ibu'        => $request->nama_ibu,
            'telepon_ibu'     => $request->telepon_ibu,
            'file_formulir'   => $path,
        ]);

        return redirect()->route('ppdb')->with('success', 'Formulir berhasil diupload! Panitia akan menghubungi Anda.');
    }

    public function show(Pendaftaran $pendaftaran)
    {
        return view('admin.show', compact('pendaftaran'));
    }

    public function edit(Pendaftaran $pendaftaran)
    {
        return view('admin.edit', compact('pendaftaran'));
    }

    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate([
            'nama_lengkap'      => 'required|string|max:255',
            'jenis_kelamin'     => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir'      => 'required|string|max:100',
            'tanggal_lahir'     => 'required|date',
            'agama'             => 'required|in:Islam,Katolik,Protestan,Hindu,Budha',
            'hp'                => 'required|string|max:20',
            'alamat'            => 'required|string',
            'rt'                => 'nullable|string|max:5',
            'rw'                => 'nullable|string|max:5',
            'kelurahan'         => 'nullable|string|max:100',
            'kecamatan'         => 'nullable|string|max:100',
            'kota'              => 'nullable|string|max:100',
            'provinsi'          => 'nullable|string|max:100',
            'asal_sekolah'      => 'required|string|max:255',
            'program_keahlian'  => 'required|in:DKV,TKJ,MPLB,Broadcasting',
            'status'            => 'required|in:pending,diterima,ditolak',
            'nama_ayah'         => 'required|string|max:255',
            'telepon_ayah'      => 'nullable|string|max:20',
            'nama_ibu'          => 'required|string|max:255',
            'telepon_ibu'       => 'nullable|string|max:20',
        ]);

        $pendaftaran->update($validated);
        return redirect()->route('admin.pendaftaran')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->file_formulir) {
            Storage::disk('public')->delete($pendaftaran->file_formulir);
        }
        $pendaftaran->delete();
        return back()->with('success', 'Data berhasil dihapus.');
    }

    public function index(Request $request)
    {
        $data = Pendaftaran::query()
            ->when($request->filled('search'), fn($q) =>
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('hp', 'like', '%' . $request->search . '%')
            )
            ->when($request->filled('program'), fn($q) =>
                $q->where('program_keahlian', $request->program)
            )
            ->when($request->filled('status'), fn($q) =>
                $q->where('status', $request->status)
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.pendaftaran', compact('data'));
    }

    public function updateStatus(Request $request, Pendaftaran $pendaftaran)
    {
        $pendaftaran->update(['status' => $request->status]);
        return back()->with('success', 'Status berhasil diperbarui.');
    }

    public function exportCsv()
    {
        $rows = Pendaftaran::latest()->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="pendaftaran-' . date('Ymd') . '.csv"',
        ];

        $callback = function () use ($rows) {
            $file = fopen('php://output', 'w');
            // BOM agar Excel bisa baca UTF-8 dengan benar
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, [
                'No', 'Nama Lengkap', 'Nama Panggilan', 'Jenis Kelamin',
                'Tempat Lahir', 'Tanggal Lahir', 'Agama',
                'Alamat', 'RT', 'RW', 'Kelurahan', 'Kecamatan', 'Kota', 'Provinsi', 'Kode Pos',
                'No. HP', 'Telepon Rumah',
                'Asal Sekolah', 'No. Ijazah', 'No. SKHUN',
                'Nama Ayah', 'Pekerjaan Ayah', 'Telepon Ayah',
                'Nama Ibu', 'Pekerjaan Ibu', 'Telepon Ibu',
                'Program Keahlian', 'Status', 'Tgl Daftar',
            ]);
            foreach ($rows as $i => $p) {
                fputcsv($file, [
                    $i + 1,
                    $p->nama_lengkap,
                    $p->nama_panggilan,
                    $p->jenis_kelamin,
                    $p->tempat_lahir,
                    $p->tanggal_lahir,
                    $p->agama,
                    $p->alamat,
                    $p->rt,
                    $p->rw,
                    $p->kelurahan,
                    $p->kecamatan,
                    $p->kota,
                    $p->provinsi,
                    // prefix ' agar Excel tidak hilangkan leading zero
                    "'" . $p->kode_pos,
                    "'" . $p->hp,
                    "'" . $p->telepon_rumah,
                    $p->asal_sekolah,
                    $p->nomor_ijazah,
                    $p->nomor_skhun,
                    $p->nama_ayah,
                    $p->pekerjaan_ayah,
                    "'" . $p->telepon_ayah,
                    $p->nama_ibu,
                    $p->pekerjaan_ibu,
                    "'" . $p->telepon_ibu,
                    $p->program_keahlian,
                    ucfirst($p->status),
                    $p->created_at->format('d/m/Y'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function cekStatus(Request $request)
    {
        $pendaftaran = null;

        if ($request->filled('hp')) {
            $pendaftaran = Pendaftaran::where('hp', $request->hp)
                ->latest()
                ->first();
        }

        return view('pages.cek-status', compact('pendaftaran'));
    }
}
