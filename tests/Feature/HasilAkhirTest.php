<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HasilAkhirTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function dm(string $peran): User
    {
        return User::where('email', "{$peran}@gdss.test")->firstOrFail();
    }

    private function payload(array $tabel): array
    {
        $alt = Alternatif::pluck('id', 'kode');
        $kri = Kriteria::pluck('id', 'kode');
        $isi = [];
        foreach ($tabel as $kodeAlt => $nilai) {
            foreach (['C3', 'C4', 'C5'] as $i => $kodeKri) {
                $isi[$alt[$kodeAlt]][$kri[$kodeKri]] = $nilai[$i];
            }
        }

        return ['nilai' => $isi];
    }

    /** Nilai contoh sama dengan sheet Simulasi TOPSIS (sama dengan KonsensusTest). */
    private function isiSemuaDanJalankan(): void
    {
        $this->actingAs($this->dm('ketua'))->post(route('penilaian.update'), $this->payload([
            'A1' => [5, 4, 4], 'A2' => [4, 5, 5], 'A3' => [4, 3, 3], 'A4' => [5, 3, 3], 'A5' => [4, 3, 4],
        ]));
        $this->actingAs($this->dm('bendahara'))->post(route('penilaian.update'), $this->payload([
            'A1' => [4, 4, 4], 'A2' => [4, 5, 4], 'A3' => [3, 3, 4], 'A4' => [4, 2, 3], 'A5' => [3, 3, 4],
        ]));
        $this->actingAs($this->dm('koordinator'))->post(route('penilaian.update'), $this->payload([
            'A1' => [5, 5, 4], 'A2' => [4, 4, 5], 'A3' => [3, 4, 3], 'A4' => [5, 3, 3], 'A5' => [4, 3, 3],
        ]));
        $this->actingAs($this->dm('ketua'))->post(route('konsensus.jalankan'));
    }

    public function test_sebelum_konsensus_tidak_ada_grafik(): void
    {
        $this->actingAs($this->dm('ketua'))->get(route('hasil.akhir'))
            ->assertOk()
            ->assertDontSee('Kesepakatan decision maker')
            ->assertDontSee('Grafik total Borda');
    }

    public function test_setelah_konsensus_menampilkan_kesepakatan_dan_grafik(): void
    {
        $this->isiSemuaDanJalankan();

        foreach (['ketua', 'bendahara', 'koordinator'] as $peran) {
            $this->actingAs($this->dm($peran))->get(route('hasil.akhir'))
                ->assertOk()
                ->assertSee('Kesepakatan decision maker')
                ->assertSee('Grafik total Borda')
                ->assertSee('Grafik nilai preferensi TOPSIS per decision maker')
                ->assertSee('peringkat 1 pada')
                ->assertSee('2 dari 3')
                ->assertSee('Hampir sepakat')
                ->assertSee('Sepakat');
        }
    }

    public function test_destinasi_paling_diperdebatkan_ditampilkan(): void
    {
        $this->isiSemuaDanJalankan();

        // Ranking TOPSIS: Yogyakarta (A2) [2,1,2] dan Banyuwangi (A5) [1,2,1] sama-sama selisih 1;
        // Banyuwangi lebih tinggi di ranking akhir sehingga dipilih sebagai yang paling diperdebatkan.
        $this->actingAs($this->dm('ketua'))->get(route('hasil.akhir'))
            ->assertSee('paling diperdebatkan')
            ->assertSee('Banyuwangi');
    }

    public function test_dasbor_grafik_hanya_tampil_setelah_konsensus(): void
    {
        $this->actingAs($this->dm('ketua'))->get(route('hasil.akhir'))
            ->assertDontSee('class="dash-band"', false);

        $this->isiSemuaDanJalankan();

        $this->actingAs($this->dm('bendahara'))->get(route('hasil.akhir'))
            ->assertOk()
            ->assertSee('class="dash-band"', false)
            ->assertSee('Tingkat kesepakatan')
            ->assertSee('Keunggulan pemenang')
            ->assertSee('class="vb"', false);
    }
}
