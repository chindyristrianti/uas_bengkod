<?php

namespace Database\Seeders;

use App\Models\Poli;
use Illuminate\Database\Seeder;

class PoliSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $polis = [
            [
                'nama_poli' => 'Poli Umum',
                'keterangan' => 'Pelayanan ini memberikan penanganan kesehatan umum bagi pasien dengan keluhan demam, batuk, pilek, serta pemeriksaan kesehatan rutin.',
            ],
            [
                'nama_poli' => 'Poli Gigi',
                'keterangan' => 'Poli ini menyediakan layanan kesehatan gigi dan mulut, mulai dari pemeriksaan, penambalan, hingga pencabutan dan perawatan gigi lainnya.',
            ],
            [
                'nama_poli' => 'Poli Anak',
                'keterangan' => 'Poli anak memberikan pelayanan kesehatan bagi bayi hingga remaja, termasuk imunisasi, evaluasi tumbuh kembang, serta pengobatan berbagai penyakit anak.',
            ],
            [
                'nama_poli' => 'Poli Mata',
                'keterangan' => 'Poli mata menyediakan layanan pemeriksaan mata, perawatan berbagai gangguan mata seperti mata merah dan katarak, serta pemeriksaan refraksi untuk menentukan penggunaan kacamata.',
            ],
            [
                'nama_poli' => 'Poli THT',
                'keterangan' => 'Poli THT menyediakan layanan pemeriksaan dan pengobatan berbagai gangguan pada telinga, hidung, dan tenggorokan seperti sinusitis, radang tenggorokan, dan masalah pendengaran.',
            ],
        ];

        foreach ($polis as $poli) {
            Poli::create($poli);
        }
    }
}
