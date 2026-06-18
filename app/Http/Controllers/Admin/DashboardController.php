<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User; // <-- PASTIKAN ANDA MENGIMPOR MODEL USER
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil Total Anggota: Hitung semua user yang memiliki role 'anggota'
        $totalAnggota = User::where('role', 'anggota')->count();
    
        // 2. (Opsional) Ambil Statistik Lain jika diperlukan
        // Anda bisa menambahkan logika Kas atau Absensi di sini
        $saldoKas = 0; // Ganti dengan logika Kas Anda
        $sesiAktif = 0; // Ganti dengan logika Absensi Anda

        // 3. Kirim variabel ke View 'admin.dashboard'
        return view('admin.dashboard', [
            'totalAnggota' => $totalAnggota, // Variabel yang dibutuhkan
            'saldoKas' => $saldoKas,       // Untuk menghindari error di view
            'sesiAktif' => $sesiAktif,     // Untuk menghindari error di view
        ]);
    }
}