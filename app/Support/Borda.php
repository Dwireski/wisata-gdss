<?php

namespace App\Support;

use InvalidArgumentException;

class Borda
{
    /**
     * Konsensus Borda Count dari ranking TOPSIS tiap decision maker.
     *
     * @param  array  $rankingPerDm  [userId => [alternatifId => ranking (1 = terbaik)]]
     * @param  int  $ketuaId  userId decision maker berjabatan tertinggi (pemutus seri)
     * @return array [alternatifId => ['total' => int, 'ranking' => int]], urut ranking akhir
     *
     * Poin per DM = jumlah alternatif + 1 - ranking (ranking 1 = poin terbanyak).
     * Total poin yang sama diputuskan oleh ranking Ketua (ranking lebih baik menang).
     */
    public static function hitung(array $rankingPerDm, int $ketuaId): array
    {
        if ($rankingPerDm === []) {
            return [];
        }
        if (! isset($rankingPerDm[$ketuaId])) {
            throw new InvalidArgumentException('Ranking Ketua tidak ditemukan.');
        }

        $altIds = array_keys(reset($rankingPerDm));
        $n = count($altIds);

        $total = array_fill_keys($altIds, 0);
        foreach ($rankingPerDm as $ranking) {
            foreach ($altIds as $id) {
                $total[$id] += $n + 1 - $ranking[$id];
            }
        }

        $rankKetua = $rankingPerDm[$ketuaId];
        usort($altIds, fn ($a, $b) => [$total[$b], $rankKetua[$a]] <=> [$total[$a], $rankKetua[$b]]);

        $hasil = [];
        foreach ($altIds as $i => $id) {
            $hasil[$id] = ['total' => $total[$id], 'ranking' => $i + 1];
        }

        return $hasil;
    }
}
