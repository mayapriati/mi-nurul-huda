<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuruStaf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruStafController extends Controller
{
    public function index()
    {
        $guru = GuruStaf::orderBy('jenis')->paginate(10);
        return view('admin.guru-staf.index', compact('guru'));
    }

    public function create()
    {
        return view('admin.guru-staf.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'        => 'required|string|max:255',
            'nip'         => 'nullable|string|max:20',
            'jabatan'     => 'required|string|max:100',
            'pendidikan'  => 'nullable|string|max:100',
            'foto'        => 'nullable|image|max:2048',
            'jenis'       => 'required',
        ]);

        $data = $request->only('nama', 'nip', 'jabatan', 'pendidikan', 'jenis');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        GuruStaf::create($data);

        return redirect()->route('admin.guru-staf.index')
                         ->with('success', 'Data guru/staf berhasil ditambahkan!');
    }

    public function edit(GuruStaf $guruStaf)
    {
        return view('admin.guru-staf.edit', compact('guruStaf'));
    }

    public function update(Request $request, GuruStaf $guruStaf)
    {
        $request->validate([
            'nama'       => 'required|string|max:255',
            'nip'        => 'nullable|string|max:20',
            'jabatan'    => 'required|string|max:100',
            'pendidikan' => 'nullable|string|max:100',
            'foto'       => 'nullable|image|max:2048',
            'jenis'      => 'required',
        ]);

        $data = $request->only('nama', 'nip', 'jabatan', 'pendidikan', 'jenis');

        if ($request->hasFile('foto')) {
            if ($guruStaf->foto) {
                Storage::disk('public')->delete($guruStaf->foto);
            }
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        $guruStaf->update($data);

        return redirect()->route('admin.guru-staf.index')
                         ->with('success', 'Data guru/staf berhasil diperbarui!');
    }

    public function destroy(GuruStaf $guruStaf)
    {
        if ($guruStaf->foto) {
            Storage::disk('public')->delete($guruStaf->foto);
        }
        $guruStaf->delete();

        return redirect()->route('admin.guru-staf.index')
                         ->with('success', 'Data guru/staf berhasil dihapus!');
    }
}