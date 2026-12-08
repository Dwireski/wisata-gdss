<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\Konsensus;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KonsensusTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function dm(string $peran): User
    {
        return User::where('email', "{$peran}@gdss.test")->firstOrFail();
    }

    /** Payload form dari nilai [kodeAlternatif => [C3, C4, C5]]. */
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

    /** Nilai contoh sama dengan sheet Simulasi TOPSIS di spreadsheet. */
    private function isiKetua(): void
    {
        $this->actingAs($this->dm('ketua'))->post(route('penilaian.update'), $this->payload([
            'A1' => [5, 4, 4], 'A2' => [4, 5, 5], 'A3' => [4, 3, 3], 'A4' => [5, 3, 3], 'A5' => [4, 3, 4],
        ]));
    }

    private function isiBendahara(): void
    {
        $this->actingAs($this->dm('bendahara'))->post(route('penilaian.update'), $this->payload([
            'A1' => [4, 4, 4], 'A2' => [4, 5, 4], 'A3' => [3, 3, 4], 'A4' => [4, 2, 3], 'A5' => [3, 3, 4],
        ]));
    }

    private function isiKoordinator(): void
    {
        $this->actingAs($this->dm('koordinator'))->post(route('penilaian.update'), $this->payload([
            'A1' => [5, 5, 4], 'A2' => [4, 4, 5], 'A3' => [3, 4, 3], 'A4' => [5, 3, 3], 'A5' => [4, 3, 3],
        ]));
    }

    private function isiSemua(): void
    {
        $this->isiKetua();
        $this->isiBendahara();
        $this->isiKoordinator();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('hasil.akhir'))->assertRedirect(route('login'));
        $this->post(route('konsensus.jalankan'))->assertRedirect(route('login'));
        $this->post(route('konsensus.reset'))->assertRedirect(route('login'));
    }

    public function test_hasil_akhir_sebelum_konsensus(): void
    {
        $this->actingAs($this->dm('ketua'))
            ->get(route('hasil.akhir'))
            ->assertOk()
            ->assertSee('Konsensus belum dijalankan');
    }

    public function test_bukan_ketua_tidak_boleh_menjalankan_atau_mereset(): void
    {
        $this->isiSemua();

        $this->actingAs($this->dm('bendahara'))->post(route('konsensus.jalankan'))->assertForbidden();
        $this->actingAs($this->dm('koordinator'))->post(route('konsensus.reset'))->assertForbidden();

        $this->assertSame(0, Konsensus::count());
    }

    public function test_tidak_bisa_dijalankan_sebelum_semua_selesai(): void
    {
        $this->isiKetua();

        $this->actingAs($this->dm('ketua'))
            ->post(route('konsensus.jalankan'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('peringatan');

        $this->assertSame(0, Konsensus::count());
    }

    public function test_ketua_menjalankan_konsensus_sesuai_spreadsheet(): void
    {
        $this->isiSemua();
        $ketua = $this->dm('ketua');

        $this->actingAs($ketua)
            ->post(route('konsensus.jalankan'))
            ->assertRedirect(route('hasil.akhir'))
            ->assertSessionHas('sukses');

        $this->assertSame(5, Konsensus::count());

        $hasil = Konsensus::with('alternatif')->get()->keyBy(fn ($k) => $k->alternatif->nama);

        $this->assertSame([14, 1], [(int) $hasil['Banyuwangi']->total_borda, (int) $hasil['Banyuwangi']->ranking_akhir]);
        $this->assertSame([13, 2], [(int) $hasil['Yogyakarta']->total_borda, (int) $hasil['Yogyakarta']->ranking_akhir]);
        $this->assertSame([9, 3], [(int) $hasil['Bali']->total_borda, (int) $hasil['Bali']->ranking_akhir]);
        $this->assertSame([6, 4], [(int) $hasil['Makassar']->total_borda, (int) $hasil['Makassar']->ranking_akhir]);
        $this->assertSame([3, 5], [(int) $hasil['Labuan Bajo']->total_borda, (int) $hasil['Labuan Bajo']->ranking_akhir]);

        $this->assertSame($ketua->id, (int) $hasil['Banyuwangi']->dijalankan_oleh);
    }

    public function test_semua_dm_dapat_melihat_hasil_akhir(): void
    {
        $this->isiSemua();
        $this->actingAs($this->dm('ketua'))->post(route('konsensus.jalankan'));

        foreach (['ketua', 'bendahara', 'koordinator'] as $peran) {
            $this->actingAs($this->dm($peran))
                ->get(route('hasil.akhir'))
                ->assertOk()
                ->assertSee('Keputusan kelompok')
                ->assertSee('Banyuwangi')
                ->assertSee('Total Borda');
        }
    }

    public function test_penilaian_terkunci_setelah_konsensus(): void
    {
        $this->isiSemua();
        $this->actingAs($this->dm('ketua'))->post(route('konsensus.jalankan'));

        $bendahara = $this->dm('bendahara');
        $sebelum = Penilaian::where('user_id', $bendahara->id)->sum('nilai');

        $this->actingAs($bendahara)->get(route('penilaian.edit'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('peringatan');

        $this->actingAs($bendahara)->post(route('penilaian.update'), $this->payload([
            'A1' => [1, 1, 1], 'A2' => [1, 1, 1], 'A3' => [1, 1, 1], 'A4' => [1, 1, 1], 'A5' => [1, 1, 1],
        ]))->assertRedirect(route('dashboard'))->assertSessionHas('peringatan');

        $this->assertEquals($sebelum, Penilaian::where('user_id', $bendahara->id)->sum('nilai'));
        $this->assertSame(5, Konsensus::count());
    }

    public function test_konsensus_tidak_dapat_dijalankan_dua_kali(): void
    {
        $this->isiSemua();
        $ketua = $this->dm('ketua');
        $this->actingAs($ketua)->post(route('konsensus.jalankan'));

        $this->actingAs($ketua)
            ->post(route('konsensus.jalankan'))
            ->assertRedirect(route('hasil.akhir'))
            ->assertSessionHas('peringatan');

        $this->assertSame(5, Konsensus::count());
    }

    public function test_reset_oleh_ketua_membuka_kunci_penilaian(): void
    {
        $this->isiSemua();
        $ketua = $this->dm('ketua');
        $this->actingAs($ketua)->post(route('konsensus.jalankan'));

        $this->actingAs($ketua)
            ->post(route('konsensus.reset'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('sukses');

        $this->assertSame(0, Konsensus::count());
        $this->actingAs($this->dm('bendahara'))->get(route('penilaian.edit'))->assertOk();
    }

    public function test_dashboard_menampilkan_tombol_dan_keputusan(): void
    {
        $this->isiSemua();

        $this->actingAs($this->dm('ketua'))->get(route('dashboard'))
            ->assertSee('Jalankan konsensus');
        $this->actingAs($this->dm('bendahara'))->get(route('dashboard'))
            ->assertDontSee('Jalankan konsensus')
            ->assertSee('Menunggu Ketua menjalankan konsensus');

        $this->actingAs($this->dm('ketua'))->post(route('konsensus.jalankan'));

        $this->actingAs($this->dm('bendahara'))->get(route('dashboard'))
            ->assertSee('Konsensus sudah dijalankan')
            ->assertSee('Banyuwangi')
            ->assertSee('Lihat hasil akhir');
    }
}
