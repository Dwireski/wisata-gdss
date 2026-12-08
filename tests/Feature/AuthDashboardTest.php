<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_halaman_login_tampil(): void
    {
        $html = $this->get('/login')->assertOk()->assertSee('Masuk')->getContent();
        $this->assertLessThan(strpos($html, '<h2>'), strpos($html, '<h1>'));
    }

    public function test_login_berhasil_dengan_akun_seeder(): void
    {
        $this->post('/login', ['email' => 'ketua@gdss.test', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        $this->from('/login')
            ->post('/login', ['email' => 'ketua@gdss.test', 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_dashboard_menampilkan_alternatif_dan_status_awal(): void
    {
        $bendahara = User::where('email', 'bendahara@gdss.test')->firstOrFail();

        $this->actingAs($bendahara)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Halo, Bendahara')
            ->assertSee('Belum menilai')
            ->assertSee('0 / 15')
            ->assertSee('Bali')
            ->assertSee('Labuan Bajo');
    }

    public function test_status_berubah_menjadi_sudah_menilai_setelah_15_nilai(): void
    {
        $ketua = User::where('email', 'ketua@gdss.test')->firstOrFail();
        $kriteriaDm = Kriteria::where('sumber', 'dm')->get();

        foreach (Alternatif::all() as $alt) {
            foreach ($kriteriaDm as $kri) {
                Penilaian::create([
                    'user_id' => $ketua->id,
                    'alternatif_id' => $alt->id,
                    'kriteria_id' => $kri->id,
                    'nilai' => 3,
                ]);
            }
        }

        $this->actingAs($ketua)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Sudah menilai')
            ->assertSee('15 / 15')
            ->assertSee('1 dari 3 decision maker sudah selesai menilai.');
    }

    public function test_logout(): void
    {
        $ketua = User::where('email', 'ketua@gdss.test')->firstOrFail();

        $this->actingAs($ketua)->post('/logout')->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
