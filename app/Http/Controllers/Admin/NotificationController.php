<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\PengumumanNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class NotificationController extends Controller
{
    // form kirim notifikasi
    public function create()
    {
        $anggota = User::where('role', 'anggota')->get();
        return view('admin.notifications.create', compact('anggota'));
    }

        
    // proses kirim notifikasi
    public function store(Request $request)
    {
        // Validasi input dari form
        $request->validate([
            'send_to' => 'required|in:all,multiple,one',
            'judul' => 'required|string|max:255',
            'pesan' => 'required|string',
            'link' => 'nullable|url',
        ]);

        $judul = $request->input('judul');
        $pesan = $request->input('pesan');
        $link = $request->input('link');
        $sendTo = $request->input('send_to');

        // Logic untuk mengirim notifikasi berdasarkan pilihan di form
        if ($sendTo === 'all') {
            $anggota = User::where('role', 'anggota')->get();
            Notification::send($anggota, new PengumumanNotification($judul, $pesan, $link));
        } elseif ($sendTo === 'multiple') {
            $request->validate(['user_ids' => 'required|array']);
            $request->validate(['user_ids.*' => 'exists:users,id']);

            $user_ids = $request->input('user_ids');
            $anggota = User::whereIn('id', $user_ids)->get();
            Notification::send($anggota, new PengumumanNotification($judul, $pesan, $link));
        } elseif ($sendTo === 'one') {
            $request->validate(['user_id' => 'required|exists:users,id']);
            $user = User::findOrFail($request->input('user_id'));
            $user->notify(new PengumumanNotification($judul, $pesan, $link));
        } else {
            return redirect()->back()->with('error', 'Pilihan target tidak valid.');
        }

        return redirect()->back()->with('success', 'Pengumuman berhasil dikirim.');
    }
}
