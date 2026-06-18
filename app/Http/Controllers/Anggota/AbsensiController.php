<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\KodeAbsensi;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
   public function index()
{
    $absensi = Absensi::with('kodeAbsensi')
        ->where('user_id', Auth::id())
        ->orderBy('created_at','desc')
            ->get();

    return view('anggota.absensi.index', compact('absensi'));
}


    // Proses scan kode absensi
    public function scan(Request $request)
    {
        $request->validate([
            'kode' => 'required|string'
        ]);

        $sesi = KodeAbsensi::where('kode', $request->kode)
            ->where('periode_mulai', '<=', now())
            ->where('periode_selesai', '>=', now())
            ->first();

        if (!$sesi) {
            return back()->with('error', 'Kode absensi tidak valid atau sudah kedaluwarsa.');
        }

        // update absensi anggota
        $absensi = Absensi::where('user_id', Auth::id())
            ->where('kode_absensi_id', $sesi->id)
            ->first();

        if (!$absensi) {
            return back()->with('error', 'Data absensi tidak ditemukan.');
        }

        if ($absensi->status == 'hadir') {
            return back()->with('info', 'Anda sudah absen pada sesi ini.');
        }

        $absensi->update([
            'status' => 'hadir',
            'scanned_at' => now()
        ]);

        return back()->with('success', 'Absensi berhasil!');
    }
      public function form()
    {
        // Logic untuk mencari kode absensi yang sedang aktif
        $kodeAbsensiAktif = KodeAbsensi::where('periode_selesai', '>', now())
                                        ->orderBy('periode_mulai', 'desc')
                                        ->first();

        // Mengirim data kode aktif ke view
        return view('anggota.absensi.form', compact('kodeAbsensiAktif'));
    }
    
}
