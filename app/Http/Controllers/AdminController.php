<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['username' => 'Username atau password salah.']);
    }

    public function dashboard()
    {
        $totalPendaftaran = Pendaftaran::count();
        $pending   = Pendaftaran::where('status', 'pending')->count();
        $diterima  = Pendaftaran::where('status', 'diterima')->count();
        $ditolak   = Pendaftaran::where('status', 'ditolak')->count();

        return view('admin.dashboard', compact('totalPendaftaran', 'pending', 'diterima', 'ditolak'));
    }

    /**
     * Export CSV — bisa diakses semua role yang punya permission 'export pendaftaran'
     */
    public function exportCsv(Request $request)
    {
        $rows = Pendaftaran::query()
            ->when($request->filled('search'), fn($q) =>
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('asal_sekolah', 'like', '%' . $request->search . '%')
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
                'No', 'Nama Lengkap', 'Nama Panggilan', 'Jenis Kelamin',
                'Tempat Lahir', 'Tanggal Lahir', 'Agama',
                'Alamat', 'RT', 'RW', 'Kelurahan', 'Kecamatan', 'Kota', 'Provinsi', 'Kode Pos',
                'No. HP', 'Telepon Rumah',
                'Asal Sekolah', 'No. Ijazah', 'No. SKHUN',
                'Nama Ayah', 'Pekerjaan Ayah', 'Telepon Ayah',
                'Nama Ibu', 'Pekerjaan Ibu', 'Telepon Ibu',
                'Program Keahlian', 'Status', 'Tgl Daftar',
            ]);
            $i = 1;
            foreach ($rows as $p) {
                fputcsv($file, [
                    $i++,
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

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}
