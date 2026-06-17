<?php

namespace App\Http\Controllers;

use App\Models\PageContent;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SiteContentController extends Controller
{
    private array $pages = ['home', 'profil', 'program', 'kesiswaan', 'kontak', 'footer'];

    public function index()
    {
        return view('admin.cms.index', ['pages' => $this->pages]);
    }

    public function edit(string $page)
    {
        abort_unless(in_array($page, $this->pages), 404);
        $content = PageContent::getPage($page);
        return view("admin.cms.{$page}", compact('content', 'page'));
    }

    public function update(Request $request, string $page)
    {
        abort_unless(in_array($page, $this->pages), 404);

        $data = $request->except(['_token', '_method']);

        // Handle file uploads (gambar)
        foreach ($request->allFiles() as $key => $file) {
            $path = $file->store("cms/{$page}", 'public');
            $data[$key] = $path;
        }

        PageContent::savePage($page, $data);

        return back()->with('success', 'Konten halaman ' . ucfirst($page) . ' berhasil disimpan.');
    }
}
