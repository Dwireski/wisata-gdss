<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\User;
use App\Services\LaporanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HasilPdfTest extends TestCase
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
        auth()->logout();
    }

    public function test_tamu_tidak_bisa_mengunduh_pdf_lengkap(): void
    {
        $this->get(route('hasil.pdf'))->assertRedirect(route('login'));
    }

    public function test_sebelum_konsensus_tidak_ada_pdf(): void
    {
        $this->actingAs($this->dm('ketua'))->get(route('hasil.pdf'))
            ->assertRedirect(route('hasil.akhir'))
            ->assertSessionHas('peringatan');

        $this->get(route('publik.pdf'))
            ->assertRedirect(route('publik'))
            ->assertSessionHas('peringatan');
    }

    public function test_decision_maker_bisa_mengunduh_pdf_lengkap(): void
    {
        $this->isiSemuaDanJalankan();

        $res = $this->actingAs($this->dm('bendahara'))->get(route('hasil.pdf'));
        $res->assertOk();
        $this->assertStringContainsString('application/pdf', $res->headers->get('content-type'));
        $this->assertStringContainsString('Hasil-GDSS-Lengkap', $res->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF', $res->getContent());
    }

    public function test_tamu_bisa_mengunduh_pdf_publik_setelah_konsensus(): void
    {
        $this->isiSemuaDanJalankan();

        $res = $this->get(route('publik.pdf'));
        $res->assertOk();
        $this->assertStringContainsString('application/pdf', $res->headers->get('content-type'));
        $this->assertStringContainsString('Hasil-GDSS-Wisata', $res->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF', $res->getContent());
    }

    public function test_data_publik_tidak_memuat_ranking_pribadi_dm(): void
    {
        $this->isiSemuaDanJalankan();

        $publik = app(LaporanService::class)->data(false);
        $this->assertSame([], $publik['rankingPerDm']);
        $this->assertSame([], $publik['skor']);

        $lengkap = app(LaporanService::class)->data(true);
        $this->assertCount(3, $lengkap['rankingPerDm']);
        $this->assertCount(3, $lengkap['skor']);
    }

    public function test_data_laporan_null_sebelum_konsensus(): void
    {
        $this->assertNull(app(LaporanService::class)->data(true));
    }

    public function test_tombol_unduh_tampil_hanya_jika_ada_hasil(): void
    {
        $this->get('/')->assertDontSee(route('publik.pdf'), false);
        $this->actingAs($this->dm('ketua'))->get(route('hasil.akhir'))->assertDontSee(route('hasil.pdf'), false);

        $this->isiSemuaDanJalankan();

        $this->get('/')->assertSee(route('publik.pdf'), false);
        $this->actingAs($this->dm('ketua'))->get(route('hasil.akhir'))->assertSee(route('hasil.pdf'), false);
    }
}
