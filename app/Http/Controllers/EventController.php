<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->paginate(20);
        return view('admin.event.index', compact('events'));
    }

    public function create()
    {
        return view('admin.event.form', ['event' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori'  => 'required|in:Prestasi,Kegiatan',
            'foto'      => 'nullable|image|max:2048',
            'level'     => 'nullable|string|max:100',
            'tahun'     => 'nullable|integer|min:2000|max:2099',
            'aktif'     => 'boolean',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('events', 'public');
        }

        $data['aktif'] = $request->boolean('aktif', true);
        Event::create($data);

        return redirect()->route('admin.event.index')->with('success', 'Event berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        return view('admin.event.form', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'kategori'  => 'required|in:Prestasi,Kegiatan',
            'foto'      => 'nullable|image|max:2048',
            'level'     => 'nullable|string|max:100',
            'tahun'     => 'nullable|integer|min:2000|max:2099',
            'aktif'     => 'boolean',
        ]);

        if ($request->hasFile('foto')) {
            Storage::disk('public')->delete($event->foto);
            $data['foto'] = $request->file('foto')->store('events', 'public');
        }

        $data['aktif'] = $request->boolean('aktif', true);
        $event->update($data);

        return redirect()->route('admin.event.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        if ($event->foto) Storage::disk('public')->delete($event->foto);
        $event->delete();
        return back()->with('success', 'Event berhasil dihapus.');
    }

    // Publik
    public function publik()
    {
        $prestasi = Event::where('kategori', 'Prestasi')->where('aktif', true)->latest()->get();
        $kegiatan = Event::where('kategori', 'Kegiatan')->where('aktif', true)->latest()->get();
        return view('pages.event', compact('prestasi', 'kegiatan'));
    }
}
