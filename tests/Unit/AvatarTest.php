<?php

namespace Tests\Unit;

use App\Support\Avatar;
use PHPUnit\Framework\TestCase;

class AvatarTest extends TestCase
{
    public function test_inisial_dari_dua_kata_pertama(): void
    {
        $this->assertSame('KP', Avatar::inisial('Ketua Panitia'));
        $this->assertSame('KA', Avatar::inisial('Koordinator Acara Besar'));
        $this->assertSame('DA', Avatar::inisial('  dwi   ahmad  '));
    }

    public function test_inisial_satu_kata_dan_kosong(): void
    {
        $this->assertSame('BE', Avatar::inisial('Bendahara'));
        $this->assertSame('X', Avatar::inisial('x'));
        $this->assertSame('?', Avatar::inisial('   '));
    }

    public function test_hue_konsisten_dan_dalam_rentang(): void
    {
        $this->assertSame(Avatar::hue('Ketua Panitia'), Avatar::hue('Ketua Panitia'));

        foreach (['Ketua Panitia', 'Bendahara', 'Koordinator Acara', 'x'] as $nama) {
            $hue = Avatar::hue($nama);
            $this->assertGreaterThanOrEqual(0, $hue);
            $this->assertLessThan(360, $hue);
        }
    }
}
