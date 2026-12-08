<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\HasilTopsis;
use App\Models\Konsensus;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use App\Services\TopsisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestinasiTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function dm(string $peran): User
    {
        return User::where('email', "{$peran}@gdss.test")->firstOrFail();
    }

    private function dataBaru(array $timpa = []): array
    {
        return array_merge([
            'nama' => 'Lombok',
            'moda' => 'Pesawat via Juanda',
            'transport_pp' => 400000,
            'penginapan' => 200000,
            'tiket_masuk' => 50000,
            'jam_tempuh' => 5.5,
        ], $timpa);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('destinasi.index'))->assertRedirect(route('login'));
        $this->post(route('destinasi.store'), $this->dataBaru())->assertRedirect(route('login'));
    }

    public function test_bukan_ketua_ditolak(): void
    {
        $bendahara = $this->dm('bendahara');
        $bali = Alternatif::where('kode', 'A1')->first();

        $this->actingAs($bendahara)->get(route('destinasi.index'))->assertForbidden();
        $this->actingAs($bendahara)->post(route('destinasi.store'), $this->dataBaru())->assertForbidden();
        $this->actingAs($bendahara)->get(route('destinasi.edit', $bali))->assertForbidden();
        $this->actingAs($bendahara)->put(route('destinasi.update', $bali), $this->dataBaru())->assertForbidden();
        $this->actingAs($bendahara)->delete(route('destinasi.destroy', $bali))->assertForbidden();

        $this->assertSame(5, Alternatif::count());
    }

    public function test_ketua_melihat_daftar_dan_skala(): void
    {
        $this->actingAs($this->dm('ketua'))
            ->get(route('destinasi.index'))
            ->assertOk()
            ->assertSee('Kelola Destinasi')
            ->assertSee('Bali')
            ->assertSee('Skala skor C1');
    }

    public function test_tambah_destinasi_menghitung_biaya_dan_skor_otomatis(): void
    {
        $this->actingAs($this->dm('ketua'))
            ->post(route('destinasi.store'), $this->dataBaru())
            ->assertRedirect(route('destinasi.index'))
            ->assertSessionHas('sukses');

        $a = Alternatif::where('nama', 'Lombok')->firstOrFail();
        $this->assertSame('A6', $a->kode);
        $this->assertSame(650000, (int) $a->biaya);
        $this->assertSame(5, $a->skor_biaya);
        $this->assertSame(5, $a->skor_jam);

        $this->actingAs($this->dm('ketua'))->post(route('destinasi.store'), $this->dataBaru([
            'nama' => 'Raja Ampat', 'transport_pp' => 3000000, 'penginapan' => 500000, 'tiket_masuk' => 100000, 'jam_tempuh' => 12,
        ]));
        $b = Alternatif::where('nama', 'Raja Ampat')->firstOrFail();
        $this->assertSame(3600000, (int) $b->biaya);
        $this->assertSame(1, $b->skor_biaya);
        $this->assertSame(1, $b->skor_jam);
    }

    public function test_validasi_input(): void
    {
        $ketua = $this->dm('ketua');

        $this->actingAs($ketua)->post(route('destinasi.store'), [])
            ->assertSessionHasErrors(['nama', 'moda', 'transport_pp', 'penginapan', 'tiket_masuk', 'jam_tempuh']);

        $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru(['transport_pp' => -1, 'jam_tempuh' => 0]))
            ->assertSessionHasErrors(['transport_pp', 'jam_tempuh']);

        $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru(['nama' => 'Bali']))
            ->assertSessionHasErrors(['nama']);

        $this->assertSame(5, Alternatif::count());
    }

    public function test_ubah_destinasi_menghitung_ulang(): void
    {
        $bali = Alternatif::where('kode', 'A1')->firstOrFail();

        $this->actingAs($this->dm('ketua'))
            ->put(route('destinasi.update', $bali), $this->dataBaru([
                'nama' => 'Bali', 'transport_pp' => 100000, 'penginapan' => 100000, 'tiket_masuk' => 100000, 'jam_tempuh' => 3,
            ]))
            ->assertRedirect(route('destinasi.index'))
            ->assertSessionHas('sukses');

        $bali->refresh();
        $this->assertSame('A1', $bali->kode);
        $this->assertSame(300000, (int) $bali->biaya);
        $this->assertSame(5, $bali->skor_biaya);
        $this->assertSame(5, $bali->skor_jam);
    }

    public function test_hapus_destinasi_ikut_menghapus_nilainya(): void
    {
        $bali = Alternatif::where('kode', 'A1')->firstOrFail();
        $c3 = Kriteria::where('kode', 'C3')->firstOrFail();
        Penilaian::create([
            'user_id' => $this->dm('bendahara')->id, 'alternatif_id' => $bali->id, 'kriteria_id' => $c3->id, 'nilai' => 4,
        ]);

        $this->actingAs($this->dm('ketua'))
            ->delete(route('destinasi.destroy', $bali))
            ->assertRedirect(route('destinasi.index'))
            ->assertSessionHas('sukses');

        $this->assertSame(4, Alternatif::count());
        $this->assertSame(0, Penilaian::where('alternatif_id', $bali->id)->count());
    }

    public function test_minimal_dua_destinasi(): void
    {
        $ketua = $this->dm('ketua');
        foreach (['A5', 'A4', 'A3'] as $kode) {
            $this->actingAs($ketua)->delete(route('destinasi.destroy', Alternatif::where('kode', $kode)->first()));
        }
        $this->assertSame(2, Alternatif::count());

        $this->actingAs($ketua)
            ->delete(route('destinasi.destroy', Alternatif::where('kode', 'A2')->first()))
            ->assertRedirect(route('destinasi.index'))
            ->assertSessionHas('peringatan');

        $this->assertSame(2, Alternatif::count());
    }

    public function test_maksimum_sembilan_dan_kode_dipakai_ulang(): void
    {
        $ketua = $this->dm('ketua');

        // Hapus A3 lalu tambah: kode A3 dipakai lagi.
        $this->actingAs($ketua)->delete(route('destinasi.destroy', Alternatif::where('kode', 'A3')->first()));
        $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru(['nama' => 'Lombok']));
        $this->assertSame('A3', Alternatif::where('nama', 'Lombok')->first()->kode);

        // Penuhi sampai 9 lalu coba tambah lagi.
        foreach (['Toba', 'Komodo', 'Derawan', 'Wakatobi'] as $nama) {
            $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru(['nama' => $nama]));
        }
        $this->assertSame(9, Alternatif::count());

        $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru(['nama' => 'Sabang']))
            ->assertSessionHas('peringatan');
        $this->assertSame(9, Alternatif::count());
    }

    public function test_terkunci_setelah_konsensus(): void
    {
        $ketua = $this->dm('ketua');
        $bali = Alternatif::where('kode', 'A1')->firstOrFail();
        Konsensus::create([
            'alternatif_id' => $bali->id, 'total_borda' => 15, 'ranking_akhir' => 1, 'dijalankan_oleh' => $ketua->id,
        ]);

        $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru())->assertSessionHas('peringatan');
        $this->actingAs($ketua)->put(route('destinasi.update', $bali), $this->dataBaru(['nama' => 'Bali Baru']))->assertSessionHas('peringatan');
        $this->actingAs($ketua)->delete(route('destinasi.destroy', $bali))->assertSessionHas('peringatan');
        $this->actingAs($ketua)->get(route('destinasi.edit', $bali))->assertRedirect(route('destinasi.index'));

        $this->assertSame(5, Alternatif::count());
        $this->assertSame('Bali', $bali->fresh()->nama);
    }

    public function test_destinasi_baru_membuat_dm_harus_menilai_lagi(): void
    {
        $bendahara = $this->dm('bendahara');
        $topsis = app(TopsisService::class);

        foreach (Alternatif::all() as $alt) {
            foreach (Kriteria::where('sumber', 'dm')->get() as $kri) {
                Penilaian::create(['user_id' => $bendahara->id, 'alternatif_id' => $alt->id, 'kriteria_id' => $kri->id, 'nilai' => 3]);
            }
        }
        $this->assertNotNull($topsis->matriks($bendahara));

        $this->actingAs($this->dm('ketua'))->post(route('destinasi.store'), $this->dataBaru());

        $this->assertNull($topsis->matriks($bendahara));
    }

    public function test_dashboard_menampilkan_tautan_hanya_untuk_ketua(): void
    {
        $this->actingAs($this->dm('ketua'))->get(route('dashboard'))->assertSee('Kelola destinasi');
        $this->actingAs($this->dm('bendahara'))->get(route('dashboard'))->assertDontSee('Kelola destinasi');
    }

    public function test_ubah_atau_hapus_destinasi_menyinkronkan_hasil_topsis_dm_selesai(): void
    {
        $bendahara = $this->dm('bendahara');
        $topsis = app(TopsisService::class);

        foreach (Alternatif::all() as $alt) {
            foreach (Kriteria::where('sumber', 'dm')->get() as $kri) {
                Penilaian::create([
                    'user_id' => $bendahara->id,
                    'alternatif_id' => $alt->id,
                    'kriteria_id' => $kri->id,
                    'nilai' => 3,
                ]);
            }
        }
        $topsis->simpan($bendahara);

        $labuanBajo = Alternatif::where('kode', 'A4')->firstOrFail();
        $skorAwal = (float) HasilTopsis::where('user_id', $bendahara->id)
            ->where('alternatif_id', $labuanBajo->id)
            ->value('skor');

        $this->actingAs($this->dm('ketua'))->put(route('destinasi.update', $labuanBajo), $this->dataBaru([
            'nama' => 'Labuan Bajo',
            'transport_pp' => 200000,
            'penginapan' => 100000,
            'tiket_masuk' => 50000,
            'jam_tempuh' => 3.0,
        ]));

        $skorBaru = (float) HasilTopsis::where('user_id', $bendahara->id)
            ->where('alternatif_id', $labuanBajo->id)
            ->value('skor');

        $this->assertGreaterThan($skorAwal, $skorBaru);

        $makassar = Alternatif::where('kode', 'A3')->firstOrFail();
        $this->actingAs($this->dm('ketua'))->delete(route('destinasi.destroy', $makassar));

        $this->assertSame(4, HasilTopsis::where('user_id', $bendahara->id)->count());
        $expected = $topsis->hitung($bendahara);
        $this->assertEqualsWithDelta(
            round($expected[$labuanBajo->id]['skor'], 4),
            (float) HasilTopsis::where('user_id', $bendahara->id)->where('alternatif_id', $labuanBajo->id)->value('skor'),
            0.0001
        );
    }

    public function test_skor_admin_memetakan_c1_c2_secara_eksplisit(): void
    {
        $bali = Alternatif::where('kode', 'A1')->firstOrFail();

        $this->assertSame($bali->skor_biaya, $bali->skorAdmin('C1'));
        $this->assertSame($bali->skor_jam, $bali->skorAdmin('C2'));

        $this->expectException(\InvalidArgumentException::class);
        $bali->skorAdmin('C9');
    }
}
