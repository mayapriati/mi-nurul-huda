<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Prestasi;
use App\Models\Pesan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBerita   = Berita::count();
        $totalGaleri   = Galeri::count();
        $totalPrestasi = Prestasi::count();
        $pesanBaru     = Pesan::where('status', 'baru')->count();
        $beritaTerbaru = Berita::latest()->take(5)->get();
        $pesanTerbaru  = Pesan::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBerita', 'totalGaleri',
            'totalPrestasi', 'pesanBaru',
            'beritaTerbaru', 'pesanTerbaru'
        ));
    }
}