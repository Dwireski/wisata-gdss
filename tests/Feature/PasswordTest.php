<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function ketua(): User
    {
        return User::where('email', 'ketua@gdss.test')->firstOrFail();
    }

    private function kirim(array $timpa = [])
    {
        return $this->actingAs($this->ketua())->post(route('akun.password.update'), array_merge([
            'password_lama' => 'password',
            'password' => 'rahasia-baru-123',
            'password_confirmation' => 'rahasia-baru-123',
        ], $timpa));
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('akun.password.edit'))->assertRedirect(route('login'));
        $this->post(route('akun.password.update'), [])->assertRedirect(route('login'));
    }

    public function test_halaman_ubah_password_terbuka(): void
    {
        $this->actingAs($this->ketua())->get(route('akun.password.edit'))
            ->assertOk()
            ->assertSee('Ubah Password');
    }

    public function test_berhasil_mengganti_password(): void
    {
        $this->kirim()->assertRedirect(route('dashboard'))->assertSessionHas('sukses');

        $ketua = $this->ketua();
        $this->assertTrue(Hash::check('rahasia-baru-123', $ketua->password));
        $this->assertFalse(Hash::check('password', $ketua->password));
    }

    public function test_password_lama_salah_ditolak(): void
    {
        $this->kirim(['password_lama' => 'salah-total'])->assertSessionHasErrors('password_lama');
        $this->assertTrue(Hash::check('password', $this->ketua()->password));
    }

    public function test_konfirmasi_tidak_cocok_ditolak(): void
    {
        $this->kirim(['password_confirmation' => 'beda-sekali-99'])->assertSessionHasErrors('password');
        $this->assertTrue(Hash::check('password', $this->ketua()->password));
    }

    public function test_terlalu_pendek_ditolak(): void
    {
        $this->kirim(['password' => 'abc', 'password_confirmation' => 'abc'])->assertSessionHasErrors('password');
    }

    public function test_tidak_boleh_sama_dengan_password_lama(): void
    {
        $this->kirim(['password' => 'password', 'password_confirmation' => 'password'])->assertSessionHasErrors('password');
    }

    public function test_hanya_mengubah_password_akun_sendiri(): void
    {
        $this->kirim()->assertRedirect(route('dashboard'));

        $bendahara = User::where('email', 'bendahara@gdss.test')->firstOrFail();
        $this->assertTrue(Hash::check('password', $bendahara->password));
    }

    public function test_tautan_ubah_password_ada_di_menu(): void
    {
        $this->actingAs($this->ketua())->get(route('dashboard'))->assertSee('Ubah password');
    }
}
