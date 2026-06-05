<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Prestasi;
use App\Models\GuruStaf;
use App\Models\Pengaturan;

class BerandaController extends Controller
{
    public function index()
    {
        $berita = Berita::where('status', 'tayang')
                        ->latest()
                        ->take(3)
                        ->get();
        $pengaturan = Pengaturan::first();
        return view('public.beranda', compact('berita', 'pengaturan'));
    }

    public function profil()
    {
        $pengaturan = Pengaturan::first();
        return view('public.profil', compact('pengaturan'));
    }

    public function galeri()
    {
        $galeri = Galeri::latest()->get();
        return view('public.galeri', compact('galeri'));
    }

    public function prestasi()
    {
        $prestasi = Prestasi::latest()->get();
        return view('public.prestasi', compact('prestasi'));
    }

    public function guruStaf()
    {
        $guru = GuruStaf::orderBy('jenis')->get();
        return view('public.guru-staf', compact('guru'));
    }
}