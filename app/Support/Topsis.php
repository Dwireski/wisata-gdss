<?php

namespace App\Support;

class Topsis
{
    /**
     * Hitung TOPSIS untuk satu decision maker.
     *
     * @param  array  $matriks  [alternatifId => [kriteriaId => skor 1-5]], urut sesuai kode alternatif.
     *                          Semua kriteria sudah berupa skor "makin besar makin baik"
     *                          (C1 dan C2 sudah dikonversi dari biaya/jam), jadi semuanya kriteria benefit.
     * @param  array  $bobot  [kriteriaId => bobot]
     * @return array [alternatifId => ['r', 'y', 'd_plus', 'd_min', 'skor', 'ranking']]
     *
     * Langkah:
     *  1. Normalisasi vektor      r  = x / akar(jumlah x^2 pada kolom)
     *  2. Normalisasi terbobot    y  = bobot x r
     *  3. Solusi ideal            A+ = nilai y terbesar tiap kolom, A- = nilai y terkecil tiap kolom
     *  4. Jarak                   D+ = akar(jumlah (y - A+)^2), D- = akar(jumlah (y - A-)^2)
     *  5. Nilai preferensi        V  = D- / (D+ + D-)   (0 sampai 1, makin besar makin baik)
     * Jika V sama, alternatif yang lebih dulu pada $matriks (kode lebih kecil) mendapat ranking lebih baik.
     */
    public static function hitung(array $matriks, array $bobot): array
    {
        // 1. Pembagi tiap kolom
        $pembagi = [];
        foreach ($bobot as $kriId => $w) {
            $jumlah = 0.0;
            foreach ($matriks as $baris) {
                $jumlah += $baris[$kriId] ** 2;
            }
            $pembagi[$kriId] = sqrt($jumlah);
        }

        // 1-2. r dan y
        $hasil = [];
        foreach ($matriks as $altId => $baris) {
            $r = [];
            $y = [];
            foreach ($bobot as $kriId => $w) {
                $r[$kriId] = $pembagi[$kriId] > 0 ? $baris[$kriId] / $pembagi[$kriId] : 0.0;
                $y[$kriId] = $w * $r[$kriId];
            }
            $hasil[$altId] = ['r' => $r, 'y' => $y];
        }

        // 3. Solusi ideal positif dan negatif
        $ideal = self::ideal($hasil);

        // 4-5. Jarak dan nilai preferensi
        foreach ($hasil as $altId => $h) {
            $dPlus = 0.0;
            $dMin = 0.0;
            foreach ($bobot as $kriId => $w) {
                $dPlus += ($h['y'][$kriId] - $ideal['plus'][$kriId]) ** 2;
                $dMin += ($h['y'][$kriId] - $ideal['min'][$kriId]) ** 2;
            }
            $dPlus = sqrt($dPlus);
            $dMin = sqrt($dMin);

            $hasil[$altId]['d_plus'] = $dPlus;
            $hasil[$altId]['d_min'] = $dMin;
            $hasil[$altId]['skor'] = ($dPlus + $dMin) > 0 ? $dMin / ($dPlus + $dMin) : 0.0;
        }

        // usort stabil di PHP 8: urutan awal dipertahankan untuk nilai yang sama.
        $ids = array_keys($hasil);
        usort($ids, fn ($a, $b) => round($hasil[$b]['skor'], 10) <=> round($hasil[$a]['skor'], 10));
        foreach ($ids as $i => $id) {
            $hasil[$id]['ranking'] = $i + 1;
        }

        return $hasil;
    }

    /**
     * Solusi ideal dari nilai terbobot (y): A+ = maksimum, A- = minimum tiap kriteria.
     *
     * @param  array  $hasil  keluaran hitung() (hanya kunci 'y' yang dipakai)
     * @return array{plus: array<int,float>, min: array<int,float>}
     */
    public static function ideal(array $hasil): array
    {
        $plus = [];
        $min = [];
        $kriteria = $hasil === [] ? [] : array_keys(reset($hasil)['y']);

        foreach ($kriteria as $kriId) {
            $kolom = array_map(fn (array $h) => $h['y'][$kriId], $hasil);
            $plus[$kriId] = max($kolom);
            $min[$kriId] = min($kolom);
        }

        return ['plus' => $plus, 'min' => $min];
    }
}
