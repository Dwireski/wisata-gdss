<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode' => 'C1', 'nama' => 'Biaya (transport PP + penginapan + tiket masuk, per orang)', 'bobot' => 0.30, 'jenis_asli' => 'cost',    'sumber' => 'admin'],
            ['kode' => 'C2', 'nama' => 'Jarak tempuh (jam, door to door)',                           'bobot' => 0.20, 'jenis_asli' => 'cost',    'sumber' => 'admin'],
            ['kode' => 'C3', 'nama' => 'Daya tarik wisata',                                          'bobot' => 0.25, 'jenis_asli' => 'benefit', 'sumber' => 'dm'],
            ['kode' => 'C4', 'nama' => 'Fasilitas (penginapan, kuliner, akses)',                     'bobot' => 0.15, 'jenis_asli' => 'benefit', 'sumber' => 'dm'],
            ['kode' => 'C5', 'nama' => 'Keamanan dan kenyamanan',                                    'bobot' => 0.10, 'jenis_asli' => 'benefit', 'sumber' => 'dm'],
        ];

        foreach ($data as $d) {
            Kriteria::updateOrCreate(['kode' => $d['kode']], $d);
        }
    }
}
