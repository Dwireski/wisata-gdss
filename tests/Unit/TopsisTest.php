<?php

namespace Tests\Unit;

use App\Support\Topsis;
use PHPUnit\Framework\TestCase;

class TopsisTest extends TestCase
{
    /** Bobot C1..C5, id kriteria 1..5. */
    private array $bobot = [1 => 0.30, 2 => 0.20, 3 => 0.25, 4 => 0.15, 5 => 0.10];

    /** Skor C1 dan C2 (Bali, Yogyakarta, Makassar, Labuan Bajo, Banyuwangi), id alternatif 1..5. */
    private array $c1 = [1 => 4, 2 => 4, 3 => 2, 4 => 1, 5 => 5];

    private array $c2 = [1 => 1, 2 => 5, 3 => 5, 4 => 5, 5 => 4];

    private function matriks(array $c345): array
    {
        $m = [];
        foreach ($c345 as $i => [$c3, $c4, $c5]) {
            $alt = $i + 1;
            $m[$alt] = [1 => $this->c1[$alt], 2 => $this->c2[$alt], 3 => $c3, 4 => $c4, 5 => $c5];
        }

        return $m;
    }

    private function ringkas(array $hasil): array
    {
        return [
            array_map(fn ($h) => round($h['skor'], 4), array_values($hasil)),
            array_map(fn ($h) => $h['ranking'], array_values($hasil)),
        ];
    }

    public function test_contoh_kecil_bisa_dihitung_dengan_tangan(): void
    {
        // Dua alternatif, dua kriteria, bobot sama. Kolom 1 = (3, 4) -> pembagi akar(9+16) = 5; kolom 2 = (4, 3) -> 5.
        $hasil = Topsis::hitung([1 => [1 => 3, 2 => 4], 2 => [1 => 4, 2 => 3]], [1 => 0.5, 2 => 0.5]);

        $this->assertEqualsWithDelta([1 => 0.6, 2 => 0.8], $hasil[1]['r'], 1e-9);
        $this->assertEqualsWithDelta([1 => 0.8, 2 => 0.6], $hasil[2]['r'], 1e-9);
        $this->assertEqualsWithDelta([1 => 0.3, 2 => 0.4], $hasil[1]['y'], 1e-9);

        $ideal = Topsis::ideal($hasil);
        $this->assertEqualsWithDelta([1 => 0.4, 2 => 0.4], $ideal['plus'], 1e-9);
        $this->assertEqualsWithDelta([1 => 0.3, 2 => 0.3], $ideal['min'], 1e-9);

        $this->assertEqualsWithDelta(0.1, $hasil[1]['d_plus'], 1e-9);
        $this->assertEqualsWithDelta(0.1, $hasil[1]['d_min'], 1e-9);
        $this->assertEqualsWithDelta(0.5, $hasil[1]['skor'], 1e-9);
        $this->assertEqualsWithDelta(0.5, $hasil[2]['skor'], 1e-9);
    }

    public function test_alternatif_terbaik_mendapat_v_satu_dan_terburuk_nol(): void
    {
        $matriks = [
            1 => [1 => 3, 2 => 3],
            2 => [1 => 3, 2 => 3],
            3 => [1 => 5, 2 => 5],
        ];
        $hasil = Topsis::hitung($matriks, [1 => 0.5, 2 => 0.5]);

        $this->assertEqualsWithDelta(1.0, $hasil[3]['skor'], 1e-9); // sama dengan solusi ideal positif
        $this->assertEqualsWithDelta(0.0, $hasil[1]['skor'], 1e-9); // sama dengan solusi ideal negatif
        $this->assertSame(1, $hasil[3]['ranking']);
    }

    public function test_dm1_sesuai_spreadsheet(): void
    {
        $hasil = Topsis::hitung($this->matriks([[5, 4, 4], [4, 5, 5], [4, 3, 3], [5, 3, 3], [4, 3, 4]]), $this->bobot);
        [$skor, $rank] = $this->ringkas($hasil);

        $this->assertEqualsWithDelta([0.5582, 0.7639, 0.4237, 0.3549, 0.7666], $skor, 0.0001);
        $this->assertSame([3, 2, 4, 5, 1], $rank);
    }

    public function test_dm2_sesuai_spreadsheet(): void
    {
        $hasil = Topsis::hitung($this->matriks([[4, 4, 4], [4, 5, 4], [3, 3, 4], [4, 2, 3], [3, 3, 4]]), $this->bobot);
        [$skor, $rank] = $this->ringkas($hasil);

        $this->assertEqualsWithDelta([0.5714, 0.8037, 0.4316, 0.3529, 0.7582], $skor, 0.0001);
        $this->assertSame([3, 1, 4, 5, 2], $rank);
    }

    public function test_dm3_sesuai_spreadsheet(): void
    {
        $hasil = Topsis::hitung($this->matriks([[5, 5, 4], [4, 4, 5], [3, 4, 3], [5, 3, 3], [4, 3, 3]]), $this->bobot);
        [$skor, $rank] = $this->ringkas($hasil);

        $this->assertEqualsWithDelta([0.5861, 0.7485, 0.4193, 0.3838, 0.7556], $skor, 0.0001);
        $this->assertSame([3, 2, 4, 5, 1], $rank);
    }

    public function test_nilai_preferensi_selalu_antara_nol_dan_satu(): void
    {
        $hasil = Topsis::hitung($this->matriks([[5, 5, 4], [4, 4, 5], [3, 4, 3], [5, 3, 3], [4, 3, 3]]), $this->bobot);

        foreach ($hasil as $h) {
            $this->assertGreaterThanOrEqual(0.0, $h['skor']);
            $this->assertLessThanOrEqual(1.0, $h['skor']);
            $this->assertEqualsWithDelta($h['d_min'] / ($h['d_plus'] + $h['d_min']), $h['skor'], 1e-12);
        }
    }

    public function test_semua_alternatif_sama_tidak_error_dan_urut_menurut_urutan(): void
    {
        $hasil = Topsis::hitung([1 => [1 => 3, 2 => 3], 2 => [1 => 3, 2 => 3]], [1 => 0.5, 2 => 0.5]);

        $this->assertSame(0.0, $hasil[1]['skor']); // D+ + D- = 0, tidak boleh membagi nol
        $this->assertSame(1, $hasil[1]['ranking']);
        $this->assertSame(2, $hasil[2]['ranking']);
    }

    public function test_skor_sama_diurutkan_menurut_urutan_alternatif(): void
    {
        $matriks = [
            1 => [1 => 3, 2 => 3],
            2 => [1 => 3, 2 => 3],
            3 => [1 => 5, 2 => 5],
        ];
        $hasil = Topsis::hitung($matriks, [1 => 0.5, 2 => 0.5]);

        $this->assertSame(1, $hasil[3]['ranking']);
        $this->assertSame(2, $hasil[1]['ranking']);
        $this->assertSame(3, $hasil[2]['ranking']);
    }
}
