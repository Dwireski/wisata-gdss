<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\HasilTopsis;
use App\Models\Kriteria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HasilTopsisTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function dm(string $email = 'ketua@gdss.test'): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    /** Payload form penilaian dari nilai [kodeAlternatif => [C3, C4, C5]]. */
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

    /** Contoh DM1 (sama dengan sheet Simulasi TOPSIS). */
    private function contohDm1(): array
    {
        return $this->payload([
            'A1' => [5, 4, 4], 'A2' => [4, 5, 5], 'A3' => [4, 3, 3], 'A4' => [5, 3, 3], 'A5' => [4, 3, 4],
        ]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('hasil.saya'))->assertRedirect(route('login'));
    }

    public function test_belum_lengkap_menampilkan_pemberitahuan(): void
    {
        $this->actingAs($this->dm())
            ->get(route('hasil.saya'))
            ->assertOk()
            ->assertSee('belum menyelesaikan penilaian');
    }

    public function test_hasil_tersimpan_dan_sesuai_spreadsheet(): void
    {
        $ketua = $this->dm();

        $this->actingAs($ketua)->post(route('penilaian.update'), $this->contohDm1())
            ->assertRedirect(route('dashboard'));

        $this->assertSame(5, HasilTopsis::where('user_id', $ketua->id)->count());

        $skor = HasilTopsis::where('user_id', $ketua->id)->with('alternatif')->get()
            ->keyBy(fn ($h) => $h->alternatif->nama);

        $this->assertEqualsWithDelta(0.5582, $skor['Bali']->skor, 0.0001);
        $this->assertEqualsWithDelta(0.7639, $skor['Yogyakarta']->skor, 0.0001);
        $this->assertEqualsWithDelta(0.7666, $skor['Banyuwangi']->skor, 0.0001);

        $this->assertSame(1, (int) $skor['Banyuwangi']->ranking);
        $this->assertSame(2, (int) $skor['Yogyakarta']->ranking);
        $this->assertSame(3, (int) $skor['Bali']->ranking);
        $this->assertSame(4, (int) $skor['Makassar']->ranking);
        $this->assertSame(5, (int) $skor['Labuan Bajo']->ranking);

        $this->actingAs($ketua)
            ->get(route('hasil.saya'))
            ->assertOk()
            ->assertSee('Peringkat pribadi')
            ->assertSee('Langkah 1: Normalisasi')
            ->assertSee('A+ (ideal positif)')
            ->assertSee('0,7666');
    }

    public function test_simpan_ulang_menghitung_ulang_tanpa_menggandakan(): void
    {
        $ketua = $this->dm();

        $this->actingAs($ketua)->post(route('penilaian.update'), $this->contohDm1());
        $semuaTiga = $this->payload([
            'A1' => [3, 3, 3], 'A2' => [3, 3, 3], 'A3' => [3, 3, 3], 'A4' => [3, 3, 3], 'A5' => [3, 3, 3],
        ]);
        $this->actingAs($ketua)->post(route('penilaian.update'), $semuaTiga);

        $this->assertSame(5, HasilTopsis::where('user_id', $ketua->id)->count());

        // Semua nilai DM sama (3), jadi urutan hanya ditentukan C1 dan C2.
        // V: Banyuwangi 0,8876 > Yogyakarta 0,7879 > Bali 0,5549 > Makassar 0,4451 > Labuan Bajo 0,3537.
        $juara = HasilTopsis::where('user_id', $ketua->id)->where('ranking', 1)->with('alternatif')->first();
        $this->assertSame('Banyuwangi', $juara->alternatif->nama);
        $this->assertEqualsWithDelta(0.8876, (float) $juara->skor, 0.0001);
    }

    public function test_dashboard_menampilkan_tautan_hasil_setelah_menilai(): void
    {
        $ketua = $this->dm();

        $this->actingAs($ketua)->get(route('dashboard'))->assertDontSee('Lihat hasil TOPSIS saya');

        $this->actingAs($ketua)->post(route('penilaian.update'), $this->contohDm1());

        $this->actingAs($ketua)->get(route('dashboard'))->assertSee('Lihat hasil TOPSIS saya');
    }
}
