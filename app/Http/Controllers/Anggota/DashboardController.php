<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Konten;

class DashboardController extends Controller
{
    public function index()
    {
        // ambil konten terbaru max 5
        $kontens = Konten::latest()->take(5)->get();

        return view('anggota.dashboard', compact('kontens'));
    }
}
