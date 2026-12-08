<?php

namespace Tests\Unit;

use App\Support\Borda;
use PHPUnit\Framework\TestCase;

class BordaTest extends TestCase
{
    public function test_sesuai_spreadsheet(): void
    {
        // Ranking TOPSIS DM1 (Ketua), DM2, DM3 untuk alternatif 1..5 (Bali..Banyuwangi).
        $ranking = [
            1 => [1 => 3, 2 => 2, 3 => 4, 4 => 5, 5 => 1],
            2 => [1 => 3, 2 => 1, 3 => 4, 4 => 5, 5 => 2],
            3 => [1 => 3, 2 => 2, 3 => 4, 4 => 5, 5 => 1],
        ];

        $hasil = Borda::hitung($ranking, 1);

        $total = array_map(fn ($h) => $h['total'], $hasil);
        ksort($total);
        $this->assertSame([1 => 9, 2 => 13, 3 => 6, 4 => 3, 5 => 14], $total);

        $rank = array_map(fn ($h) => $h['ranking'], $hasil);
        ksort($rank);
        $this->assertSame([1 => 3, 2 => 2, 3 => 4, 4 => 5, 5 => 1], $rank);

        $this->assertSame([5, 2, 1, 3, 4], array_keys($hasil)); // urut ranking akhir
    }

    public function test_seri_diputuskan_ranking_ketua(): void
    {
        // Ketua (user 1) memilih alternatif 10; DM lain memilih 20. Total sama (3 vs 3).
        $ranking = [
            1 => [10 => 1, 20 => 2],
            2 => [10 => 2, 20 => 1],
        ];

        $hasil = Borda::hitung($ranking, 1);

        $this->assertSame(3, $hasil[10]['total']);
        $this->assertSame(3, $hasil[20]['total']);
        $this->assertSame(1, $hasil[10]['ranking']);
        $this->assertSame(2, $hasil[20]['ranking']);

        // Jika Ketua adalah user 2, pemenang berbalik.
        $hasil = Borda::hitung($ranking, 2);
        $this->assertSame(1, $hasil[20]['ranking']);
    }

    public function test_poin_mengikuti_jumlah_alternatif(): void
    {
        $ranking = [
            1 => [1 => 1, 2 => 2, 3 => 3],
            2 => [1 => 1, 2 => 3, 3 => 2],
        ];

        $hasil = Borda::hitung($ranking, 1);

        $this->assertSame(6, $hasil[1]['total']); // 3 + 3 poin
        $this->assertSame(3, $hasil[2]['total']); // 2 + 1
        $this->assertSame(3, $hasil[3]['total']); // 1 + 2
    }
}
