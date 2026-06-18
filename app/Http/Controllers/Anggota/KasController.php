<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\PembayaranKas;
use Illuminate\Support\Facades\Auth;

class KasController extends Controller
{
    // Tampilkan tagihan kas anggota
    public function index()
    {
       $tagihan = PembayaranKas::select('pembayaran_kas.*')
            ->join('kas', 'pembayaran_kas.kas_id', '=', 'kas.id')
            ->where('pembayaran_kas.user_id', Auth::id())
            ->orderBy('kas.periode_mulai', 'desc')
            ->with('kas')
            ->get();

        return view('anggota.kas.index', compact('tagihan'));
    }
}
