<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Membuat user untuk semua role:
     * - 1 Admin
     * - 4 Dokter (untuk 4 poli berbeda)
     * - 5 Pasien (dengan No. RM auto-generate)
     */
    public function run(): void
    {
        // 1. ADMIN
        User::create([
            'nama' => 'Administrator',
            'email' => 'admin@poliklinik.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'alamat' => 'Jl. manyaran No. 12, Semarang',
            'no_ktp' => '0000000000000001',
            'no_hp' => '082141200307'
        ]);

        // 2. DOKTER (4 dokter untuk 4 poli berbeda)
        $dokters = [
            [
                'nama' => 'Dr. Wijaya Kusumo, Sp.PD',
                'email' => 'dokter@poliklinik.com',
                'password' => Hash::make('dokter123'),
                'role' => 'dokter',
                'alamat' => 'Jl. melati No. 34, Semarang',
                'no_ktp' => '0000000000000002',
                'no_hp' => '00000001',
                'id_poli' => 1 // Poli Umum
            ],
            [
                'nama' => 'Dr. Siti Aminah, Sp.KG',
                'email' => 'dokter.gigi@poliklinik.com',
                'password' => Hash::make('dokter123'),
                'role' => 'dokter',
                'alamat' => 'Jl. Mawar No. 08, Semarang',
                'no_ktp' => '0000000000000003',
                'no_hp' => '00000002',
                'id_poli' => 2 // Poli Gigi
            ],
            [
                'nama' => 'Dr. Rizky, Sp.A',
                'email' => 'dokter.anak@poliklinik.com',
                'password' => Hash::make('dokter123'),
                'role' => 'dokter',
                'alamat' => 'Jl. Tulip No. 02, Semarang',
                'no_ktp' => '0000000000000003',
                'no_hp' => '00000003',
                'id_poli' => 3 // Poli Anak
            ],
            [
                'nama' => 'Dr. Vallery, Sp.M',
                'email' => 'dokter.mata@poliklinik.com',
                'password' => Hash::make('dokter123'),
                'role' => 'dokter',
                'alamat' => 'Jl. Kamboja No. 56, Semarang',
                'no_ktp' => '0000000000000004',
                'no_hp' => '00000004',
                'id_poli' => 4 // Poli Mata
            ],
        ];

        foreach ($dokters as $dokter) {
            User::create($dokter);
        }

        // 3. PASIEN (5 pasien dengan No. RM realistic)
        $pasiens = [
            [
                'nama' => 'Syakila Pembayun',
                'email' => 'Syakila@gmail.com',
                'password' => Hash::make('12345678'),
                'role' => 'pasien',
                'alamat' => 'Jl. kelinci No. 12, Semarang',
                'no_ktp' => '2347070800000001',
                'no_hp' => '11111111',
                'no_rm' => date('Ym') . '-001'
            ],
            [
                'nama' => 'Delvira Tandi',
                'email' => 'delvira@gmail.com',
                'password' => Hash::make('12345678'),
                'role' => 'pasien',
                'alamat' => 'Jl. Monyet No. 24, Semarang',
                'no_ktp' => '2347070800000002',
                'no_hp' => '22222222',
                'no_rm' => date('Ym') . '-002'
            ],
            [
                'nama' => 'Yessica Muliyawati',
                'email' => 'Yessica@gmail.com',
                'password' => Hash::make('12345678'),
                'role' => 'pasien',
                'alamat' => 'Jl. tikus No. 06, Semarang',
                'no_ktp' => '2347070800000003',
                'no_hp' => '33333333',
                'no_rm' => date('Ym') . '-003'
            ],
            [
                'nama' => 'Vallery Ananda',
                'email' => 'Vallery@gmail.com',
                'password' => Hash::make('12345678'),
                'role' => 'pasien',
                'alamat' => 'Jl. Melati No. 78, Semarang',
                'no_ktp' => '2347070800000004',
                'no_hp' => '44444444',
                'no_rm' => date('Ym') . '-004'
            ],
            [
                'nama' => 'Jericho',
                'email' => 'Jericho@gmail.com',
                'password' => Hash::make('12345678'),
                'role' => 'pasien',
                'alamat' => 'Jl. Panda No. 90, Semarang',
                'no_ktp' => '2347070800000005',
                'no_hp' => '55555555',
                'no_rm' => date('Ym') . '-005'
            ],
        ];

        foreach ($pasiens as $pasien) {
            User::create($pasien);
        }
    }
}
