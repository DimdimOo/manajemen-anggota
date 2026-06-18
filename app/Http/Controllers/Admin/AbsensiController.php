<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KodeAbsensi;
use App\Models\Absensi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;


class AbsensiController extends Controller
{
public function generate()
{
    $kode = strtoupper(Str::random(6));

    $kodeAbsensi = KodeAbsensi::create([
        'kode' => $kode,
        'periode_mulai' => now(),
        'periode_selesai' => now()->addMinutes(10), // berlaku 10 menit
        'created_by' => Auth::id(),
    ]);

    // buat absensi pending untuk semua anggota
    $anggota = User::where('role','anggota')->get();
    foreach ($anggota as $user) {
        Absensi::create([
            'user_id' => $user->id,
            'kode_absensi_id' => $kodeAbsensi->id,
            'status' => 'pending',
            'scanned_at' => null,
        ]);
    }

    return redirect()->back()->with('success', 'Kode absensi berhasil dibuat: '.$kode);
}


    // Tampilkan semua sesi absensi
    public function index()
    {
        $sesi = KodeAbsensi::with('absensi.user')->orderBy('periode_mulai','desc')->get();
        return view('admin.absensi.index', compact('sesi'));
    }

    // Form buat sesi baru
    public function createSesi()
    {
        return view('admin.absensi.create');
    }
//
    public function show($id)
{
    $sesi = KodeAbsensi::with('absensi.user')->findOrFail($id);

    return view('admin.absensi.show', compact('sesi'));
}

    // Simpan sesi baru
    public function storeSesi(Request $request)
    {
        $request->validate([
            'periode_mulai' => 'required|date',
            'periode_selesai' => 'required|date|after_or_equal:periode_mulai',
        ]);

        $kode = strtoupper(Str::random(6));

        $sesi = KodeAbsensi::create([
            'kode' => $kode,
            'periode_mulai' => $request->periode_mulai,
            'periode_selesai' => $request->periode_selesai,
            'created_by' => Auth::id(),
        ]);

        // buat absensi pending untuk semua anggota
        $anggota = User::where('role','anggota')->get();
        foreach($anggota as $user){
            Absensi::create([
                'user_id' => $user->id,
                'kode_absensi_id' => $sesi->id,
                'status' => 'pending',
                'scanned_at' => null

            ]);
        }
        return redirect()->route('admin.absensi.index')->with('success','Sesi absensi berhasil dibuat!');
    }
      public function destroy(KodeAbsensi $kodeAbsensi)
    {
        // Fitur ini secara otomatis akan menghapus semua data absensi anggota
        // karena kita sudah menggunakan `onDelete('cascade')` di migration.
        $kodeAbsensi->delete();

       return redirect()->route('admin.absensi.index')->with('success', 'Kode absensi berhasil dihapus.');
    }
}
