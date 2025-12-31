<?php

namespace Database\Seeders;

use App\Models\DaftarPoli;
use App\Models\Periksa;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PeriksaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Membuat data pemeriksaan:
     * - 70% dari pendaftaran sudah diperiksa
     * - Biaya periksa = Rp 150.000 (jasa dokter) + biaya obat
     * - Tanggal pemeriksaan realistic (1-7 hari yang lalu)
     */
    public function run(): void
    {
        $daftarPolis = DaftarPoli::all();

        // Catatan pemeriksaan yang realistic
        $catatanList = [
            'Pasien mengalami demam ringan dengan suhu 38°C disertai batuk berdahak. Didiagnosis ISPA dan diberikan obat penurun panas serta antibiotik. Dianjurkan istirahat selama 3 hari.',
            'Tekanan darah tercatat 120/80 mmHg dan suhu tubuh 36,5°C. Keadaan umum baik. Pasien diberikan vitamin dan obat lambung serta dianjurkan kontrol kembali satu minggu kemudian.',
            'Ditemukan infeksi ringan pada tenggorokan dengan pembesaran amandel. Diagnosis menunjukkan tonsilitis dan pasien mendapatkan terapi antibiotik 3 kali sehari selama 5 hari.',
            'Pasien menjalani pemeriksaan kesehatan rutin. Hasil pemeriksaan laboratorium dalam batas normal. Diberikan multivitamin untuk menjaga daya tahan tubuh.',
            'Pasien mengalami rinitis alergi musiman dengan keluhan bersin dan hidung terasa gatal. Terapi yang diberikan berupa antihistamin dan dekongestan.',
            'Keluhan gangguan lambung berupa mual dan muntah. Diagnosis gastritis ditegakkan dan pasien diberi obat lambung serta antasida, disertai anjuran diet lunak selama 3 hari.',
            'Mata tampak merah, berair, dan terasa perih. Diagnosis konjungtivitis ditegakkan dan diberikan tetes mata serta salep mata.',
            'Pasien mengeluhkan sakit kepala tipe tegang tanpa adanya gangguan neurologis. Terapi yang diberikan berupa analgesik dan pelemas otot.',
            'Pasien menjalani kontrol rutin diabetes melitus. Kadar gula darah terkontrol dengan baik. Disarankan melanjutkan pengobatan dan menjalani diet rendah gula.',
            'Pasien mengalami batuk kering yang berlangsung lama. Diagnosis bronkitis ditegakkan dan diberikan obat batuk serta bronkodilator.',
            'Ditemukan gigi berlubang pada gigi geraham kanan atas. Tindakan penambalan direncanakan pada kunjungan selanjutnya.',
        
        ];

        // Proses 70% dari total pendaftaran (sisanya belum diperiksa)
        $processedDaftarPolis = $daftarPolis->take(ceil($daftarPolis->count() * 0.7));

        foreach ($processedDaftarPolis as $index => $daftarPoli) {
            // Biaya periksa minimal = Jasa dokter Rp 150.000
            // Nanti akan ditambah biaya obat di DetailPeriksaSeeder
            $jasaDokter = 150000;
            $biayaObatEstimasi = rand(0, 100000); // Estimasi, akan dihitung ulang saat ada detail obat

            Periksa::create([
                'id_daftar_poli' => $daftarPoli->id,
                'tgl_periksa' => Carbon::now()->subDays(rand(1, 7))->setHour(rand(8, 16))->setMinute(rand(0, 59)),
                'catatan' => $catatanList[$index % count($catatanList)],
                'biaya_periksa' => $jasaDokter + $biayaObatEstimasi, // Akan diupdate di DetailPeriksaSeeder
            ]);
        }
    }
}
