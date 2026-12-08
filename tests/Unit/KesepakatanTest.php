<?php

namespace Tests\Unit;

use App\Support\Kesepakatan;
use PHPUnit\Framework\TestCase;

class KesepakatanTest extends TestCase
{
    /** Ranking tiga DM dari spreadsheet (Ketua, Bendahara, Koordinator). */
    private function contoh(): array
    {
        return [
            1 => [1 => 3, 2 => 1, 3 => 4, 4 => 5, 5 => 2],
            2 => [1 => 3, 2 => 1, 3 => 4, 4 => 5, 5 => 2],
            3 => [1 => 3, 2 => 1, 3 => 5, 4 => 4, 5 => 2],
        ];
    }

    public function test_ringkasan_per_destinasi(): void
    {
        $r = Kesepakatan::ringkas($this->contoh());

        $this->assertSame(3, $r['jumlah_dm']);
        $this->assertSame(3, $r['per_alt'][2]['peringkat1']);
        $this->assertSame(0, $r['per_alt'][1]['peringkat1']);
        $this->assertSame(['terbaik' => 4, 'terburuk' => 5, 'selisih' => 1], [
            'terbaik' => $r['per_alt'][3]['terbaik'],
            'terburuk' => $r['per_alt'][3]['terburuk'],
            'selisih' => $r['per_alt'][3]['selisih'],
        ]);
        $this->assertSame('Sepakat', $r['per_alt'][2]['status']);
        $this->assertSame('Hampir sepakat', $r['per_alt'][4]['status']);
    }

    public function test_paling_diperdebatkan_mengikuti_urutan_jika_seri(): void
    {
        // Destinasi 3 dan 4 sama-sama selisih 1; yang lebih dulu pada urutan hasil menang.
        $this->assertSame(3, Kesepakatan::ringkas($this->contoh(), [2, 5, 1, 3, 4])['paling_diperdebatkan']);
        $this->assertSame(4, Kesepakatan::ringkas($this->contoh(), [2, 5, 1, 4, 3])['paling_diperdebatkan']);
    }

    public function test_semua_sepakat_tidak_ada_yang_diperdebatkan(): void
    {
        $sama = [1 => [10 => 1, 20 => 2], 2 => [10 => 1, 20 => 2]];
        $r = Kesepakatan::ringkas($sama);

        $this->assertNull($r['paling_diperdebatkan']);
        $this->assertSame('Sepakat', $r['per_alt'][10]['status']);
    }

    public function test_beda_pendapat_dan_input_kosong(): void
    {
        $beda = [1 => [10 => 1, 20 => 3, 30 => 2], 2 => [10 => 3, 20 => 1, 30 => 2]];
        $r = Kesepakatan::ringkas($beda);

        $this->assertSame(2, $r['per_alt'][10]['selisih']);
        $this->assertSame('Beda pendapat', $r['per_alt'][10]['status']);
        $this->assertSame(10, $r['paling_diperdebatkan']);

        $this->assertSame(['jumlah_dm' => 0, 'per_alt' => [], 'paling_diperdebatkan' => null], Kesepakatan::ringkas([]));
    }
}
