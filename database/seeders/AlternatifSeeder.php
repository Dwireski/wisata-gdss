<?php

namespace Database\Seeders;

use App\Models\Alternatif;
use Illuminate\Database\Seeder;

class AlternatifSeeder extends Seeder
{
    public function run(): void
    {
        // Data dari spreadsheet pendukung (sheet "Biaya (C1)" dan "Jam Tempuh (C2)").
        $data = [
            ['kode' => 'A1', 'nama' => 'Bali',        'moda' => 'Bus + ferry',                    'transport_pp' => 550000,  'penginapan' => 350000, 'tiket_masuk' => 90000,  'jam_tempuh' => 12.75],
            ['kode' => 'A2', 'nama' => 'Yogyakarta',  'moda' => 'Kereta (Malabar)',               'transport_pp' => 720000,  'penginapan' => 300000, 'tiket_masuk' => 115000, 'jam_tempuh' => 7.25],
            ['kode' => 'A3', 'nama' => 'Makassar',    'moda' => 'Pesawat via Juanda',             'transport_pp' => 2400000, 'penginapan' => 350000, 'tiket_masuk' => 50000,  'jam_tempuh' => 6.35],
            ['kode' => 'A4', 'nama' => 'Labuan Bajo', 'moda' => 'Pesawat via Juanda',             'transport_pp' => 3500000, 'penginapan' => 450000, 'tiket_masuk' => 90000,  'jam_tempuh' => 6.30],
            ['kode' => 'A5', 'nama' => 'Banyuwangi',  'moda' => 'Kereta (Ijen Ekspres)',          'transport_pp' => 350000,  'penginapan' => 250000, 'tiket_masuk' => 46000,  'jam_tempuh' => 8.60],
        ];

        foreach ($data as $d) {
            $d['biaya'] = $d['transport_pp'] + $d['penginapan'] + $d['tiket_masuk'];
            Alternatif::updateOrCreate(['kode' => $d['kode']], $d);
        }
    }
}
