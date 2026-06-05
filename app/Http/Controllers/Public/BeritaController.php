<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::where('status', 'tayang')
                        ->latest()
                        ->paginate(9);
        return view('public.berita.index', compact('berita'));
    }

    public function show($slug)
    {
        $berita = Berita::where('slug', $slug)
                        ->where('status', 'tayang')
                        ->firstOrFail();
        return view('public.berita.show', compact('berita'));
    }
}