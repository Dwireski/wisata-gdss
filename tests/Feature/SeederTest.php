<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_data_awal_lengkap(): void
    {
        $this->assertSame(3, User::count());
        $this->assertSame(5, Alternatif::count());
        $this->assertSame(5, Kriteria::count());
        $this->assertEqualsWithDelta(1.0, Kriteria::sum('bobot'), 0.0001);
        $this->assertSame(3, User::max('level'));
        $this->assertSame('ketua', User::where('level', 3)->value('role'));
    }

    public function test_total_biaya_dan_skor_alternatif(): void
    {
        $skorBiaya = Alternatif::orderBy('kode')->get()->pluck('skor_biaya', 'nama')->all();
        $skorJam = Alternatif::orderBy('kode')->get()->pluck('skor_jam', 'nama')->all();

        $this->assertSame(
            ['Bali' => 4, 'Yogyakarta' => 4, 'Makassar' => 2, 'Labuan Bajo' => 1, 'Banyuwangi' => 5],
            $skorBiaya
        );
        $this->assertSame(
            ['Bali' => 1, 'Yogyakarta' => 5, 'Makassar' => 5, 'Labuan Bajo' => 5, 'Banyuwangi' => 4],
            $skorJam
        );
        $this->assertSame(990000, Alternatif::where('kode', 'A1')->value('biaya'));
        $this->assertSame(4040000, Alternatif::where('kode', 'A4')->value('biaya'));
    }
}
