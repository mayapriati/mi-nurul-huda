<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pesan;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();
        return view('public.kontak', compact('pengaturan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:100',
            'email'  => 'required|email',
            'subjek' => 'required|string|max:200',
            'pesan'  => 'required|string',
        ]);

        Pesan::create($request->only('nama', 'email', 'subjek', 'pesan'));

        return redirect()->route('kontak')
                         ->with('success', 'Pesan berhasil dikirim!');
    }
}