<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use App\Services\KonsensusService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublikTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    /** Semua DM mengisi nilai, lalu Ketua menjalankan konsensus. Yogyakarta diberi nilai tertinggi. */
    private function jalankanKonsensus(): void
    {
        $kriteriaDm = Kriteria::where('sumber', 'dm')->get();
        foreach (User::all() as $dm) {
            foreach (Alternatif::all() as $a) {
                foreach ($kriteriaDm as $k) {
                    Penilaian::create([
                        'user_id' => $dm->id, 'alternatif_id' => $a->id, 'kriteria_id' => $k->id,
                        'nilai' => $a->nama === 'Yogyakarta' ? 5 : 3,
                    ]);
                }
            }
        }
        $svc = app(KonsensusService::class);
        $svc->jalankan($svc->ketua());
    }

    public function test_tamu_bisa_membuka_halaman_publik_tanpa_login(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('masih berlangsung')
            ->assertSee('Masuk sebagai DM')
            ->assertSee('0 dari 3 decision maker');
    }

    public function test_sebelum_konsensus_hasil_tidak_bocor(): void
    {
        $this->get('/')->assertDontSee('id="tiga-besar"', false)->assertDontSee('id="ranking"', false)->assertDontSee('Kita berangkat ke');
    }

    public function test_setelah_konsensus_hasil_kelompok_tampil(): void
    {
        $this->jalankanKonsensus();

        $this->get('/')
            ->assertOk()
            ->assertSee('Keputusan kelompok')
            ->assertSee('Kita berangkat ke')
            ->assertSee('id="tiga-besar"', false)
            ->assertSee('id="ranking"', false)
            ->assertSee('Perbandingan per kriteria')
            ->assertSee('Yogyakarta')
            ->assertSee('Alur keputusan kelompok')
            ->assertDontSee('masih berlangsung');
    }

    public function test_data_pribadi_dan_hasil_per_dm_tidak_ditampilkan(): void
    {
        $this->jalankanKonsensus();
        User::where('role', 'ketua')->first()->forceFill(['nim' => '240601110999'])->save();

        $res = $this->get('/')->assertOk();
        $res->assertDontSee('ketua@gdss.test')
            ->assertDontSee('bendahara@gdss.test')
            ->assertDontSee('240601110999')
            ->assertDontSee('peringkat (poin)')
            ->assertDontSee('Nilai preferensi')
            ->assertDontSee('Reset konsensus')
            ->assertDontSee('Jalankan konsensus');
        // nama dan jabatan DM boleh tampil
        $res->assertSee('Ketua Panitia')->assertSee('Bendahara')->assertSee('Koordinator Acara');
    }

    public function test_reset_konsensus_mengembalikan_halaman_ke_belum_diumumkan(): void
    {
        $this->jalankanKonsensus();
        app(KonsensusService::class)->reset();

        $this->get('/')->assertSee('masih berlangsung')->assertDontSee('id="tiga-besar"', false);
    }

    public function test_halaman_publik_hanya_baca(): void
    {
        $this->post('/')->assertStatus(405);
        $this->post('/konsensus')->assertRedirect(route('login'));
    }

    public function test_dm_login_tetap_bisa_melihat_halaman_publik_dengan_nav_dm(): void
    {
        $this->actingAs(User::where('role', 'ketua')->first())
            ->get('/')
            ->assertOk()
            ->assertSee('id="menu-user"', false)
            ->assertDontSee('Masuk sebagai DM');
    }

    public function test_nav_dm_punya_tautan_halaman_publik(): void
    {
        $this->actingAs(User::where('role', 'bendahara')->first())
            ->get(route('dashboard'))
            ->assertSee('Halaman publik');
    }

    public function test_halaman_login_punya_tautan_kembali_ke_halaman_publik(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Kembali ke halaman publik')
            ->assertSee('href="'.route('publik').'"', false);
    }

    public function test_halaman_login_tetap_ada_untuk_tamu(): void
    {
        $this->get('/login')->assertOk()->assertSee('GDSS Wisata');
    }

    public function test_halaman_publik_punya_tab_urut_dan_sorotan(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('id="sorotan"', false)
            ->assertSee('Paling hemat')
            ->assertSee('Paling dekat')
            ->assertSee('data-urut="murah"', false)
            ->assertSee('data-urut="cepat"', false)
            ->assertSee('id="baris-destinasi"', false)
            ->assertDontSee('Paling menarik');
    }

    public function test_destinasi_tanpa_foto_memakai_ilustrasi_bertema(): void
    {
        $bali = view('partials.foto', ['alt' => new Alternatif(['nama' => 'Bali Uji']), 'kelas' => ''])->render();
        $this->assertStringContainsString('foto-fallback', $bali);
        $this->assertStringContainsString('sc-bali', $bali);
        $this->assertStringContainsString('class="scene"', $bali);

        $lain = view('partials.foto', ['alt' => new Alternatif(['nama' => 'Tempat Baru']), 'kelas' => ''])->render();
        $this->assertStringContainsString('sc-umum', $lain);
        $this->assertStringContainsString('aria-label="Tempat Baru"', $lain);
    }

    public function test_halaman_publik_aman_saat_belum_ada_destinasi_dan_footer_di_luar_main(): void
    {
        Alternatif::query()->delete();

        $res = $this->get('/')->assertOk()->assertSee('Belum ada destinasi');
        $html = $res->getContent();
        $this->assertLessThan(strpos($html, '<footer'), strpos($html, '</main>'));
    }
}
