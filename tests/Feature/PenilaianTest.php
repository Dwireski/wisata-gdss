<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenilaianTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function dm(string $email = 'bendahara@gdss.test'): User
    {
        return User::where('email', $email)->firstOrFail();
    }

    /** Payload lengkap: semua alternatif x kriteria DM berisi $nilai. */
    private function payload(int $nilai = 3): array
    {
        $isi = [];
        foreach (Alternatif::all() as $alt) {
            foreach (Kriteria::where('sumber', 'dm')->get() as $kri) {
                $isi[$alt->id][$kri->id] = $nilai;
            }
        }

        return ['nilai' => $isi];
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('penilaian.edit'))->assertRedirect(route('login'));
        $this->post(route('penilaian.update'), $this->payload())->assertRedirect(route('login'));
    }

    public function test_form_menampilkan_alternatif_dan_kriteria_dm(): void
    {
        $this->actingAs($this->dm())
            ->get(route('penilaian.edit'))
            ->assertOk()
            ->assertSee('Bali')
            ->assertSee('Banyuwangi')
            ->assertSee('Daya tarik wisata')
            ->assertSee('Fasilitas')
            ->assertSee('Keamanan');
    }

    public function test_simpan_lengkap_membuat_15_nilai(): void
    {
        $dm = $this->dm();

        $this->actingAs($dm)
            ->post(route('penilaian.update'), $this->payload(4))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('sukses');

        $this->assertSame(15, Penilaian::where('user_id', $dm->id)->count());

        $this->actingAs($dm)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Penilaian berhasil disimpan.', false)
            ->assertSee('Sudah menilai')
            ->assertSee('15 / 15');
    }

    public function test_simpan_tidak_lengkap_ditolak(): void
    {
        $dm = $this->dm();
        $isi = $this->payload();
        $altId = array_key_first($isi['nilai']);
        $kriId = array_key_first($isi['nilai'][$altId]);
        unset($isi['nilai'][$altId][$kriId]);

        $this->actingAs($dm)
            ->post(route('penilaian.update'), $isi)
            ->assertSessionHasErrors("nilai.{$altId}.{$kriId}");

        $this->assertSame(0, Penilaian::where('user_id', $dm->id)->count());
    }

    public function test_nilai_di_luar_rentang_ditolak(): void
    {
        $dm = $this->dm();

        foreach ([0, 6] as $salah) {
            $isi = $this->payload();
            $altId = array_key_first($isi['nilai']);
            $kriId = array_key_first($isi['nilai'][$altId]);
            $isi['nilai'][$altId][$kriId] = $salah;

            $this->actingAs($dm)
                ->post(route('penilaian.update'), $isi)
                ->assertSessionHasErrors("nilai.{$altId}.{$kriId}");
        }

        $this->assertSame(0, Penilaian::where('user_id', $dm->id)->count());
    }

    public function test_simpan_ulang_memperbarui_bukan_menggandakan(): void
    {
        $dm = $this->dm();

        $this->actingAs($dm)->post(route('penilaian.update'), $this->payload(3));
        $this->actingAs($dm)->post(route('penilaian.update'), $this->payload(5));

        $this->assertSame(15, Penilaian::where('user_id', $dm->id)->count());
        $this->assertSame(15, Penilaian::where('user_id', $dm->id)->where('nilai', 5)->count());
    }

    public function test_penilaian_tiap_dm_terpisah(): void
    {
        $bendahara = $this->dm();
        $koordinator = $this->dm('koordinator@gdss.test');

        $this->actingAs($bendahara)->post(route('penilaian.update'), $this->payload(5));

        $this->assertSame(15, Penilaian::where('user_id', $bendahara->id)->count());
        $this->assertSame(0, Penilaian::where('user_id', $koordinator->id)->count());
    }

    public function test_form_terisi_dari_nilai_tersimpan(): void
    {
        $dm = $this->dm();
        $this->actingAs($dm)->post(route('penilaian.update'), $this->payload(4));

        $this->actingAs($dm)
            ->get(route('penilaian.edit'))
            ->assertOk()
            ->assertViewHas('nilai', function (array $nilai) {
                $semua = collect($nilai)->flatten();

                return $semua->count() === 15 && $semua->every(fn ($v) => (int) $v === 4);
            });
    }
}
