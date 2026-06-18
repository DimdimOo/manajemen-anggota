<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Carbon; // <-- PENTING: Import class Carbon

class PengumumanNotification extends Notification
{
    use Queueable;

    public $judul;
    public $pesan;
    public $link;
    public $tanggal;

    public function __construct($judul, $pesan, $link)
    {
        $this->judul = $judul;
        $this->pesan = $pesan;
         $this->pesan = $pesan;
        
        $this->link= $link;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
           return [
        'judul' => $this->judul,
        'pesan' => $this->pesan,
        // Ini adalah perbaikan utama. Simpan link sebagai string biasa.
        'link' => $this->link, 
        'waktu' => now()->format('d M Y H:i:s'),
        ];
    }

    public function toArray($notifiable)
    {
        return [
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            // Mengirim objek Carbon, Laravel akan meng-handle serialisasi
            'link' => $this->link, 
        ];
    }
}