<?php

namespace App\Support;

/** Ringkasan tingkat kesepakatan antar decision maker dari peringkat TOPSIS masing-masing. */
class Kesepakatan
{
    /**
     * @param  array<int,array<int,int>>  $rankingPerDm  [dmId => [alternatifId => peringkat]]
     * @param  int[]  $urutan  urutan alternatif pada hasil (kosong = urutan alternatif DM pertama)
     * @return array{jumlah_dm:int, per_alt:array<int,array<string,mixed>>, paling_diperdebatkan:?int}
     */
    public static function ringkas(array $rankingPerDm, array $urutan = []): array
    {
        if ($rankingPerDm === []) {
            return ['jumlah_dm' => 0, 'per_alt' => [], 'paling_diperdebatkan' => null];
        }

        if ($urutan === []) {
            $urutan = array_keys(reset($rankingPerDm));
        }

        $perAlt = [];
        $paling = null;
        $selisihTerbesar = 0;

        foreach ($urutan as $altId) {
            $ranks = [];
            foreach ($rankingPerDm as $ranking) {
                if (isset($ranking[$altId])) {
                    $ranks[] = (int) $ranking[$altId];
                }
            }
            if ($ranks === []) {
                continue;
            }

            $terbaik = min($ranks);
            $terburuk = max($ranks);
            $selisih = $terburuk - $terbaik;

            $perAlt[$altId] = [
                'terbaik' => $terbaik,
                'terburuk' => $terburuk,
                'selisih' => $selisih,
                'peringkat1' => count(array_filter($ranks, fn (int $r) => $r === 1)),
                'status' => self::status($selisih),
            ];

            if ($selisih > $selisihTerbesar) {
                $selisihTerbesar = $selisih;
                $paling = $altId;
            }
        }

        return ['jumlah_dm' => count($rankingPerDm), 'per_alt' => $perAlt, 'paling_diperdebatkan' => $paling];
    }

    public static function status(int $selisih): string
    {
        return match (true) {
            $selisih === 0 => 'Sepakat',
            $selisih === 1 => 'Hampir sepakat',
            default => 'Beda pendapat',
        };
    }
}
