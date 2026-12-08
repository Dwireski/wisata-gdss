<?php

namespace Tests\Unit;

use App\Support\Skor;
use PHPUnit\Framework\TestCase;

class SkorTest extends TestCase
{
    private array $biaya = [[800000, 5], [1500000, 4], [2500000, 3], [3500000, 2]];

    private array $jam = [[7.5, 5], [9.0, 4], [10.5, 3], [11.5, 2]];

    public function test_skor_biaya_sesuai_spreadsheet(): void
    {
        $this->assertSame(5, Skor::konversi(646000, $this->biaya));   // Banyuwangi
        $this->assertSame(4, Skor::konversi(990000, $this->biaya));   // Bali
        $this->assertSame(4, Skor::konversi(1135000, $this->biaya));  // Yogyakarta
        $this->assertSame(2, Skor::konversi(2800000, $this->biaya));  // Makassar
        $this->assertSame(1, Skor::konversi(4040000, $this->biaya));  // Labuan Bajo
    }

    public function test_skor_jam_sesuai_spreadsheet(): void
    {
        $this->assertSame(1, Skor::konversi(12.75, $this->jam));  // Bali
        $this->assertSame(5, Skor::konversi(7.25, $this->jam));   // Yogyakarta
        $this->assertSame(5, Skor::konversi(6.35, $this->jam));   // Makassar
        $this->assertSame(5, Skor::konversi(6.30, $this->jam));   // Labuan Bajo
        $this->assertSame(4, Skor::konversi(8.60, $this->jam));   // Banyuwangi
    }

    public function test_batas_inklusif(): void
    {
        $this->assertSame(5, Skor::konversi(800000, $this->biaya));
        $this->assertSame(4, Skor::konversi(800001, $this->biaya));
        $this->assertSame(5, Skor::konversi(7.5, $this->jam));
        $this->assertSame(4, Skor::konversi(7.51, $this->jam));
    }
}
