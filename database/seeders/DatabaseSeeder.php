<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PoliSeeder::class,          // master poli
            UserSeeder::class,          // admin, dokter, pasien
            ObatSeeder::class,          // master obat
            JadwalPeriksaSeeder::class, // jadwal dokter
            DaftarPoliSeeder::class,    // pendaftaran pasien
            PeriksaSeeder::class,       // pemeriksaan
            DetailPeriksaSeeder::class, // detail + obat
        ]);
    }
}
