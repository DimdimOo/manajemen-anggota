<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Konten;

class KontenController extends Controller
{
    public function index()
    {
        $kontens = Konten::latest()->get();
        return view('anggota.konten.index', compact('kontens'));
    }

    public function show($id)
    {
        $konten = Konten::findOrFail($id);
        return view('anggota.konten.show', compact('konten'));
    }
}
