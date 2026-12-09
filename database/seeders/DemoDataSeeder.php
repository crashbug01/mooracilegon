<?php

namespace Database\Seeders;

use App\Models\tabelAlternatif;
use App\Models\tabelKriteria;
use App\Models\tabelMKeputusan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data CONTOH untuk mencoba aplikasi. Nilai pada matriks hanya ilustrasi,
 * bukan data resmi sekolah mana pun.
 *
 * Jalankan: php artisan db:seed --class=DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $kriteria = [
                ['Jumlah Murid', 0.371, 'benefit'],
                ['Jumlah Kelas', 0.2273, 'benefit'],
                ['Jenis Sarana dan Prasarana', 0.1559, 'benefit'],
                ['Kerusakan', 0.1083, 'cost'],
                ['Jumlah Guru', 0.0727, 'benefit'],
                ['Perpustakaan', 0.0441, 'benefit'],
                ['Jumlah Laboratorium', 0.0203, 'benefit'],
            ];

            // Urutan nilai mengikuti urutan kriteria di atas.
            $sekolah = [
                ['SDN Purwakarta 1', [412, 12, 9, 3, 18, 1, 1]],
                ['SDN Tamansari 1', [356, 10, 8, 4, 15, 1, 0]],
                ['SDN Kependilan', [298, 9, 7, 2, 13, 0, 0]],
                ['SDN Cilegon V', [441, 13, 10, 5, 20, 1, 1]],
                ['SDN Cibeber 1', [377, 11, 8, 3, 16, 1, 0]],
                ['SDN Kedaleman 1', [264, 8, 6, 4, 11, 0, 0]],
                ['SDN Cikerai II', [325, 9, 7, 2, 14, 1, 0]],
                ['SDN Kenanga', [289, 8, 6, 3, 12, 0, 0]],
                ['SDN Pecinan', [402, 12, 9, 4, 17, 1, 1]],
                ['SDN Semangraya I', [338, 10, 7, 2, 15, 1, 0]],
            ];

            $idKriteria = [];
            foreach ($kriteria as [$nama, $bobot, $sifat]) {
                $idKriteria[] = tabelKriteria::firstOrCreate(
                    ['nama_kriteria' => $nama],
                    ['bobot' => $bobot, 'sifat' => $sifat],
                )->id_kriteria;
            }

            foreach ($sekolah as [$nama, $nilai]) {
                $alt = tabelAlternatif::firstOrCreate(
                    ['nama_alternatif' => $nama],
                    ['alamat' => 'Kota Cilegon, Banten (data contoh)'],
                );

                foreach ($nilai as $i => $v) {
                    tabelMKeputusan::updateOrCreate(
                        ['id_alternatif' => $alt->id_alternatif, 'id_kriteria' => $idKriteria[$i]],
                        ['nilai' => $v],
                    );
                }
            }
        });
    }
}
