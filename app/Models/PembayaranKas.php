<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranKas extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kas_id',
        'jumlah',
        'status',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class ,'user_id');
    }

    // Relasi ke Kas
    public function kas()
    {
        return $this->belongsTo(Kas::class ,'kas_id');
    }
}
