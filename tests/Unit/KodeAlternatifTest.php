<?php

namespace Tests\Unit;

use App\Support\KodeAlternatif;
use PHPUnit\Framework\TestCase;

class KodeAlternatifTest extends TestCase
{
    public function test_kode_berikutnya_setelah_yang_terakhir(): void
    {
        $this->assertSame('A6', KodeAlternatif::berikut(['A1', 'A2', 'A3', 'A4', 'A5']));
        $this->assertSame('A1', KodeAlternatif::berikut([]));
    }

    public function test_memakai_nomor_kosong_terkecil(): void
    {
        $this->assertSame('A3', KodeAlternatif::berikut(['A1', 'A2', 'A4', 'A5']));
    }

    public function test_null_jika_penuh(): void
    {
        $semua = array_map(fn ($i) => 'A'.$i, range(1, 9));
        $this->assertNull(KodeAlternatif::berikut($semua, 9));
        $this->assertSame('A10', KodeAlternatif::berikut($semua, 10));
    }
}
