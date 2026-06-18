<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KodeAbsensi extends Model
{
    use HasFactory;
    protected $table = 'kode_absensi';

    protected $fillable = [
        'kode',
        'periode_mulai',
        'periode_selesai',
        'created_by',
    ];

    // Relasi ke absensi
    public function absensi()
    {
        return $this->hasMany(Absensi::class, 'kode_absensi_id');
    }
}
