<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JadwalPeriksa extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_dokter',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'aktif'
    ];

    /**
     * Relasi ke dokter
     */
    public function dokter()
    {
        return $this->belongsTo(User::class, 'id_dokter');
    }

    /**
     * Relasi ke daftar poli
     */
    public function daftarPoli()
    {
        return $this->hasMany(DaftarPoli::class, 'id_jadwal');
    }

    /**
     * Relasi ke poli lewat dokter menggunakan hasOneThrough
     */
    public function poli()
    {
        return $this->hasOneThrough(
            Poli::class,       // Model target
            User::class,       // Model perantara (dokter)
            'id',              // FK di User yang terhubung ke JadwalPeriksa.id_dokter
            'id',              // PK di Poli
            'id_dokter',       // FK di JadwalPeriksa ke User
            'id_poli'          // FK di User ke Poli
        );
    }
}
