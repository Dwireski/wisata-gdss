<?php

namespace App\Support;

class Skor
{
    /**
     * Ubah nilai mentah (rupiah / jam) menjadi skor 1-5 berdasarkan skala.
     * $skala: [[batas_atas, skor], ...] terurut naik. Di atas batas terakhir => 1.
     */
    public static function konversi(float $nilai, array $skala): int
    {
        foreach ($skala as [$batas, $skor]) {
            if ($nilai <= $batas) {
                return $skor;
            }
        }

        return 1;
    }
}
