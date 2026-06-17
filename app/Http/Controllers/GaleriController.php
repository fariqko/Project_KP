<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->paginate(20);
        return view('admin.galeri.index', compact('galeris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'    => 'required|string|max:255',
            'foto'     => 'required|image|max:2048',
            'kategori' => 'required|string|max:100',
        ]);

        $path = $request->file('foto')->store('galeri', 'public');

        Galeri::create([
            'judul'    => $request->judul,
            'foto'     => $path,
            'kategori' => $request->kategori,
        ]);

        return back()->with('success', 'Foto berhasil ditambahkan.');
    }

    public function destroy(Galeri $galeri)
    {
        Storage::disk('public')->delete($galeri->foto);
        $galeri->delete();
        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function publik()
    {
        $galeris = Galeri::latest()->paginate(12);
        $kategori = Galeri::select('kategori')->distinct()->pluck('kategori');
        return view('pages.galeri', compact('galeris', 'kategori'));
    }
}
