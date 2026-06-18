<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User; // Tambahan: Import User untuk relasi
use App\Models\KodeAbsensi; // Tambahan: Import KodeAbsensi (asumsi nama class benar)

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi'; // OK: Custom table name

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'kode_absensi_id',
        'status',
        'scanned_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'scanned_at' => 'datetime', // Tambahan: Cast ke datetime agar bisa format date/time
    ];

    // Relasi ke User (one-to-many dari User side)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke KodeAbsensi (many-to-one: banyak absensi ke satu kode)
    public function kodeAbsensi()
    {
        return $this->belongsTo(KodeAbsensi::class, 'kode_absensi_id');
    }
}
