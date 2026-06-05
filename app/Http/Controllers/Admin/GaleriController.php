<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::latest()->paginate(12);
        return view('admin.galeri.index', compact('galeri'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'      => 'required|string|max:255',
            'foto'       => 'required|image|max:2048',
            'keterangan' => 'nullable|string',
            'album'      => 'nullable|string|max:100',
        ]);

        $data = $request->only('judul', 'keterangan', 'album');
        $data['foto'] = $request->file('foto')->store('galeri', 'public');

        Galeri::create($data);

        return redirect()->route('admin.galeri.index')
                         ->with('success', 'Foto berhasil ditambahkan!');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $request->validate([
            'judul'      => 'required|string|max:255',
            'foto'       => 'nullable|image|max:2048',
            'keterangan' => 'nullable|string',
            'album'      => 'nullable|string|max:100',
        ]);

        $data = $request->only('judul', 'keterangan', 'album');

        if ($request->hasFile('foto')) {
            Storage::disk('public')->delete($galeri->foto);
            $data['foto'] = $request->file('foto')->store('galeri', 'public');
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')
                         ->with('success', 'Foto berhasil diperbarui!');
    }

    public function destroy(Galeri $galeri)
    {
        Storage::disk('public')->delete($galeri->foto);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')
                         ->with('success', 'Foto berhasil dihapus!');
    }
}