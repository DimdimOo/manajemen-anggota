<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model // Pastikan nama class adalah Anggota
{
    use HasFactory;

    protected $table = 'anggotas'; // Plural untuk tabel database
    protected $fillable = ['nama', 'email']; // Sesuaikan field

    // HAPUS jika ada: public function getRouteKeyName() { return 'anggotum'; }
    // Biarkan default (menggunakan 'id' sebagai route key)
}
