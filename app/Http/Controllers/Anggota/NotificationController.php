<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notes = Auth::user()->notifications()->paginate(15);
        return view('anggota.notifications.index', compact('notes'));
    }

    public function show($id)
    {
        $notif = Auth::user()->notifications()->findOrFail($id);
        // tandai dibaca
        if (is_null($notif->read_at)) $notif->markAsRead();

        return view('anggota.notifications.show', ['notif' => $notif]);
    }

    public function markRead($id)
    {
        $notif = Auth::user()->notifications()->findOrFail($id);
        $notif->markAsRead();
        return back();
    }

    public function markAllRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return back();
    }
}
