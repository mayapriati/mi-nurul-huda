<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();
        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'sambutan'     => 'nullable|string',
            'alamat'       => 'nullable|string',
            'telepon'      => 'nullable|string|max:20',
            'email'        => 'nullable|email',
            'maps_embed'   => 'nullable|string',
            'fb_url'       => 'nullable|url',
            'ig_url'       => 'nullable|url',
            'logo'         => 'nullable|image|max:2048',
        ]);

        $pengaturan = Pengaturan::first();
        $data = $request->only(
            'nama_sekolah', 'sambutan', 'alamat',
            'telepon', 'email', 'maps_embed', 'fb_url', 'ig_url'
        );

        if ($request->hasFile('logo')) {
            if ($pengaturan && $pengaturan->logo) {
                Storage::disk('public')->delete($pengaturan->logo);
            }
            $data['logo'] = $request->file('logo')->store('pengaturan', 'public');
        }

        if ($pengaturan) {
            $pengaturan->update($data);
        } else {
            Pengaturan::create($data);
        }

        return redirect()->route('admin.pengaturan.index')
                         ->with('success', 'Pengaturan berhasil disimpan!');
    }
}