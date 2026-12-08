<?php

namespace App\Support;

/** Pembuat kode alternatif (A1..A9) yang memakai nomor terkecil yang masih kosong. */
class KodeAlternatif
{
    /** @param string[] $dipakai kode yang sudah ada, mis. ['A1','A2'] */
    public static function berikut(array $dipakai, int $maks = 9): ?string
    {
        for ($i = 1; $i <= $maks; $i++) {
            if (! in_array('A'.$i, $dipakai, true)) {
                return 'A'.$i;
            }
        }

        return null;
    }
}
