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
            'jenis_kelamin'   => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir'    => 'required|string|max:100',
            'tanggal_lahir'   => 'required|date',
            'agama'           => 'required|in:Islam,Katolik,Hindu,Budha,Protestan',
            'alamat'          => 'required|string',
            'kelurahan'       => 'nullable|string|max:100',
            'kecamatan'       => 'nullable|string|max:100',
            'kota'            => 'nullable|string|max:100',
            'provinsi'        => 'nullable|string|max:100',
            'hp'              => 'required|digits_between:10,15',
            'asal_sekolah'    => 'required|string|max:255',
            'nama_ayah'       => 'required|string|max:255',
            'telepon_ayah'    => 'nullable|string|max:20',
            'nama_ibu'        => 'required|string|max:255',
            'telepon_ibu'     => 'nullable|string|max:20',
            'program_keahlian'=> 'required|in:DKV,TKJ,MPLB,Broadcasting',
        ]);

        Pendaftaran::create($validated);

        return redirect()->route('ppdb')->with('success', 'Pendaftaran berhasil dikirim! Panitia akan menghubungi Anda segera.');
    }

    public function uploadFormulir(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'    => 'required|string|max:255',
            'jenis_kelamin'   => 'required|in:Laki-laki,Perempuan',
            'agama'           => 'required|in:Islam,Katolik,Protestan,Hindu,Budha',
            'tempat_lahir'    => 'required|string|max:100',
            'tanggal_lahir'   => 'required|date',
            'hp'              => 'required|digits_between:10,15',
            'alamat'          => 'required|string',
            'kelurahan'       => 'nullable|string|max:100',
            'kecamatan'       => 'nullable|string|max:100',
            'kota'            => 'nullable|string|max:100',
            'provinsi'        => 'nullable|string|max:100',
            'asal_sekolah'    => 'required|string|max:255',
            'program_keahlian'=> 'required|in:DKV,TKJ,MPLB,Broadcasting',
            'nama_ayah'       => 'required|string|max:255',
            'telepon_ayah'    => 'nullable|string|max:20',
            'nama_ibu'        => 'required|string|max:255',
            'telepon_ibu'     => 'nullable|string|max:20',
            'file_formulir'   => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        $validated['file_formulir'] = $request->file('file_formulir')->store('formulir', 'public');

        Pendaftaran::create($validated);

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
        $validated = $request->validate([
            'status' => 'required|in:pending,diterima,ditolak',
        ]);

        $pendaftaran->update($validated);
        return back()->with('success', 'Status berhasil diperbarui.');
    }

    public function exportCsv(Request $request)
    {
        $rows = Pendaftaran::query()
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
            ->cursor();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="pendaftaran-' . date('Ymd') . '.csv"',
        ];

        $callback = function () use ($rows) {
            $file = fopen('php://output', 'w');
            // BOM agar Excel bisa baca UTF-8 dengan benar
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, [
                'No', 'Nama Lengkap', 'Jenis Kelamin',
                'Tempat Lahir', 'Tanggal Lahir', 'Agama',
                'Alamat', 'Kelurahan', 'Kecamatan', 'Kota', 'Provinsi',
                'No. HP', 'Asal Sekolah',
                'Nama Ayah', 'Telepon Ayah',
                'Nama Ibu', 'Telepon Ibu',
                'Program Keahlian', 'Status', 'Tgl Daftar',
            ]);
            foreach ($rows as $i => $p) {
                fputcsv($file, [
                    $i + 1,
                    $p->nama_lengkap,
                    $p->jenis_kelamin,
                    $p->tempat_lahir,
                    $p->tanggal_lahir,
                    $p->agama,
                    $p->alamat,
                    $p->kelurahan,
                    $p->kecamatan,
                    $p->kota,
                    $p->provinsi,
                    // prefix ' agar Excel tidak hilangkan leading zero
                    "'" . $p->hp,
                    $p->asal_sekolah,
                    $p->nama_ayah,
                    "'" . $p->telepon_ayah,
                    $p->nama_ibu,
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
        // Selalu tampilkan semua data, difilter nama jika ada input
        // Urutan: diterima → pending → ditolak, lalu terbaru di tiap grup
        $pendaftarans = Pendaftaran::query()
            ->when($request->filled('nama'), fn($q) =>
                $q->where('nama_lengkap', 'like', '%' . $request->nama . '%')
            )
            ->orderByRaw("FIELD(status, 'diterima', 'pending', 'ditolak')")
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('pages.cek-status', compact('pendaftarans'));
    }
}
