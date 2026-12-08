<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiTest extends TestCase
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

    private function isiKetua(): void
    {
        $this->actingAs($this->dm('ketua'))->post(route('penilaian.update'), $this->payload([
            'A1' => [5, 4, 4], 'A2' => [4, 5, 5], 'A3' => [4, 3, 3], 'A4' => [5, 3, 3], 'A5' => [4, 3, 4],
        ]));
    }

    /** Nilai contoh sama dengan sheet Simulasi TOPSIS (sama dengan KonsensusTest). */
    private function isiSemuaDanJalankan(): void
    {
        $this->isiKetua();
        $this->actingAs($this->dm('bendahara'))->post(route('penilaian.update'), $this->payload([
            'A1' => [4, 4, 4], 'A2' => [4, 5, 4], 'A3' => [3, 3, 4], 'A4' => [4, 2, 3], 'A5' => [3, 3, 4],
        ]));
        $this->actingAs($this->dm('koordinator'))->post(route('penilaian.update'), $this->payload([
            'A1' => [5, 5, 4], 'A2' => [4, 4, 5], 'A3' => [3, 4, 3], 'A4' => [5, 3, 3], 'A5' => [4, 3, 3],
        ]));
        $this->actingAs($this->dm('ketua'))->post(route('konsensus.jalankan'));
    }

    public function test_toast_sukses_tampil_sekali(): void
    {
        $html = $this->actingAs($this->dm('ketua'))
            ->withSession(['sukses' => 'Pesan uji sukses'])
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('class="toast ok"', false)
            ->getContent();

        $this->assertSame(1, substr_count($html, 'Pesan uji sukses'));
    }

    public function test_toast_peringatan_tampil_sekali(): void
    {
        $html = $this->actingAs($this->dm('ketua'))
            ->withSession(['peringatan' => 'Pesan uji peringatan'])
            ->get(route('destinasi.index'))
            ->assertOk()
            ->assertSee('class="toast err"', false)
            ->getContent();

        $this->assertSame(1, substr_count($html, 'Pesan uji peringatan'));
    }

    public function test_form_penilaian_punya_progres_skala_dan_info_destinasi(): void
    {
        $this->actingAs($this->dm('bendahara'))->get(route('penilaian.edit'))
            ->assertOk()
            ->assertSee('0 dari 15 nilai terisi')
            ->assertSee('id="form-penilaian"', false)
            ->assertSee('data-loading="Menyimpan..."', false)
            ->assertSee('Skor biaya')
            ->assertSee('Skor jarak')
            ->assertSee('Sangat baik')
            ->assertSee('Daya tarik wisata');
    }

    public function test_progres_form_menghitung_nilai_tersimpan(): void
    {
        $this->isiKetua();

        $this->actingAs($this->dm('ketua'))->get(route('penilaian.edit'))
            ->assertSee('15 dari 15 nilai terisi');
    }

    public function test_podium_menampilkan_tiga_teratas_berurutan(): void
    {
        $this->isiSemuaDanJalankan();

        $this->actingAs($this->dm('bendahara'))->get(route('hasil.akhir'))
            ->assertOk()
            ->assertSee('Podium')
            ->assertSee('class="pod p1"', false)
            ->assertSeeInOrder([
                '<div class="pod-name">Yogyakarta</div>',
                '<div class="pod-name">Banyuwangi</div>',
                '<div class="pod-name">Bali</div>',
            ], false);
    }

    public function test_hasil_saya_menampilkan_ringkasan_pilihan_terbaik(): void
    {
        $this->isiKetua();

        $this->actingAs($this->dm('ketua'))->get(route('hasil.saya'))
            ->assertOk()
            ->assertSee('Pilihan terbaik Anda')
            ->assertSee('Peringkat pribadi')
            ->assertSee('Banyuwangi');

        $this->actingAs($this->dm('bendahara'))->get(route('hasil.saya'))
            ->assertSee('belum menyelesaikan penilaian')
            ->assertDontSee('Pilihan terbaik Anda');
    }

    public function test_form_destinasi_punya_pratinjau_skor_dan_tombol_memuat(): void
    {
        $this->actingAs($this->dm('ketua'))->get(route('destinasi.index'))
            ->assertOk()
            ->assertSee('Pratinjau skor otomatis')
            ->assertSee('id="pv-sb"', false)
            ->assertSee('data-loading="Menyimpan..."', false)
            ->assertSee('data-loading="Menghapus..."', false);
    }

    public function test_tombol_memuat_di_login_dan_ubah_password(): void
    {
        $this->get(route('login'))->assertSee('data-loading="Memproses..."', false);

        $this->actingAs($this->dm('ketua'))->get(route('akun.password.edit'))
            ->assertSee('data-loading="Menyimpan..."', false);
    }

    public function test_tombol_jalankan_dan_reset_konsensus_memuat(): void
    {
        $this->isiSemuaDanJalankan();

        $this->actingAs($this->dm('ketua'))->get(route('hasil.akhir'))
            ->assertSee('data-loading="Mereset..."', false);
    }
}
