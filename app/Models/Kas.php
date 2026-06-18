<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jumlah',
        'periode_mulai',
        'periode_selesai',
    ];

    // Relasi ke pembayaran
    public function pembayaran()
    {
        return $this->hasMany(PembayaranKas::class, 'kas_id');
    }
}
