<?php

/*
 * Skala konversi C1 (biaya) dan C2 (jam tempuh) menjadi skor 1-5.
 * Format tiap baris: [batas_atas_inklusif, skor]. Di atas batas terakhir => skor 1.
 * Nilai sama dengan sheet "Kriteria dan Skala" pada spreadsheet pendukung.
 */
return [
    'skala_biaya' => [
        [800000, 5],
        [1500000, 4],
        [2500000, 3],
        [3500000, 2],
    ],
    'skala_jam' => [
        [7.5, 5],
        [9.0, 4],
        [10.5, 3],
        [11.5, 2],
    ],
];
