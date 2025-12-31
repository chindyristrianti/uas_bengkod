<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Poli extends Model
{
    use HasFactory;

    protected $table = 'polis';

    protected $fillable = [
        'nama_poli',
        'keterangan',
    ];

    /**
     * Relasi: Poli memiliki banyak Dokter
     * - Hanya user dengan role dokter
     * - Urut berdasarkan nama (BIAR TIDAK ACAK)
     */
    public function dokters()
    {
        return $this->hasMany(User::class, 'id_poli', 'id')
                    ->where('role', 'dokter')
                    ->orderBy('nama', 'asc');
    }

    /**
     * Relasi: Poli memiliki banyak Jadwal Periksa
     * (melalui dokter/User)
     */
    public function jadwalPeriksas()
    {
        return $this->hasManyThrough(
            JadwalPeriksa::class,
            User::class,
            'id_poli',     // FK di users
            'id_dokter',   // FK di jadwal_periksas
            'id',          // PK di polis
            'id'           // PK di users
        );
    }
}
