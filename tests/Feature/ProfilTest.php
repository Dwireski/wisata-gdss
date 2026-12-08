<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\User;
use App\Support\Avatar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ProfilTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private string $tempPublic = '';

    /** PNG 1x1 yang valid, supaya tes tidak bergantung pada ekstensi GD. */
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempPublic = storage_path('framework/testing/public-profil-'.uniqid());
        File::ensureDirectoryExists($this->tempPublic);
        $this->app->usePublicPath($this->tempPublic);
    }

    protected function tearDown(): void
    {
        if ($this->tempPublic !== '' && is_dir($this->tempPublic)) {
            File::deleteDirectory($this->tempPublic);
        }
        parent::tearDown();
    }

    private function dm(string $peran): User
    {
        return User::where('email', "{$peran}@gdss.test")->firstOrFail();
    }

    private function png(string $nama = 'foto.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($nama, base64_decode(self::PNG));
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

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('profil.show'))->assertRedirect(route('login'));
        $this->get(route('profil.edit'))->assertRedirect(route('login'));
        $this->post(route('profil.update'), [])->assertRedirect(route('login'));
    }

    public function test_halaman_profil_menampilkan_data_pengguna(): void
    {
        $this->actingAs($this->dm('ketua'))->get(route('profil.show'))
            ->assertOk()
            ->assertSee('Ketua Panitia')
            ->assertSee('ketua@gdss.test')
            ->assertSee('Informasi akun')
            ->assertSee('Level 3')
            ->assertSee('Pemegang keputusan')
            ->assertSee('Belum diisi');
    }

    public function test_kemampuan_peran_berbeda_untuk_ketua_dan_anggota(): void
    {
        $ketua = $this->actingAs($this->dm('ketua'))->get(route('profil.show'))->getContent();
        $this->assertSame(4, substr_count($ketua, 'class="cap ya"'));
        $this->assertSame(0, substr_count($ketua, 'class="cap tidak"'));

        $bendahara = $this->actingAs($this->dm('bendahara'))->get(route('profil.show'))->getContent();
        $this->assertSame(2, substr_count($bendahara, 'class="cap ya"'));
        $this->assertSame(2, substr_count($bendahara, 'class="cap tidak"'));
        $this->assertStringNotContainsString('Pemegang keputusan', $bendahara);
    }

    public function test_progres_dan_ringkasan_mengikuti_penilaian(): void
    {
        $this->actingAs($this->dm('ketua'))->get(route('profil.show'))
            ->assertSee('0%')
            ->assertSee('Belum lengkap')
            ->assertSee('Pilihan teratas Anda muncul setelah penilaian lengkap.')
            ->assertSee('Konsensus belum dijalankan oleh Ketua.');

        $this->isiKetua();

        $this->actingAs($this->dm('ketua'))->get(route('profil.show'))
            ->assertSee('100%')
            ->assertSee('Penilaian lengkap')
            ->assertSee('Pilihan teratas Anda')
            ->assertSee('Banyuwangi')
            ->assertSee('Hasil TOPSIS saya');
    }

    public function test_menu_pengguna_ada_di_semua_halaman(): void
    {
        $this->actingAs($this->dm('bendahara'))->get(route('dashboard'))
            ->assertOk()
            ->assertSee('id="menu-user"', false)
            ->assertSee('id="user-panel"', false)
            ->assertSee('Lihat profil')
            ->assertSee('Ubah password')
            ->assertSee('Keluar');
    }

    public function test_avatar_inisial_tampil_jika_belum_ada_foto(): void
    {
        $this->actingAs($this->dm('ketua'))->get(route('dashboard'))
            ->assertSee('av-fallback', false)
            ->assertSee('>KP<', false);
    }

    public function test_halaman_edit_mengunci_email_dan_jabatan(): void
    {
        $this->actingAs($this->dm('ketua'))->get(route('profil.edit'))
            ->assertOk()
            ->assertSee('name="nama"', false)
            ->assertSee('name="nim"', false)
            ->assertSee('name="foto"', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('value="ketua@gdss.test" disabled', false);
    }

    public function test_ubah_nama_dan_nim(): void
    {
        $bendahara = $this->dm('bendahara');

        $this->actingAs($bendahara)
            ->post(route('profil.update'), ['nama' => 'Bendahara Baru', 'nim' => '240601110099'])
            ->assertRedirect(route('profil.show'))
            ->assertSessionHas('sukses');

        $bendahara->refresh();
        $this->assertSame('Bendahara Baru', $bendahara->name);
        $this->assertSame('240601110099', $bendahara->nim);

        $this->actingAs($bendahara)->get(route('profil.show'))->assertSee('240601110099');
    }

    public function test_jabatan_level_dan_email_tidak_bisa_diubah_lewat_formulir(): void
    {
        $bendahara = $this->dm('bendahara');
        $role = $bendahara->role;
        $level = $bendahara->level;

        $this->actingAs($bendahara)->post(route('profil.update'), [
            'nama' => 'Bendahara',
            'role' => 'ketua',
            'level' => 99,
            'email' => 'penyusup@gdss.test',
            'id' => 1,
        ])->assertSessionHasNoErrors();

        $bendahara->refresh();
        $this->assertSame($role, $bendahara->role);
        $this->assertSame($level, $bendahara->level);
        $this->assertSame('bendahara@gdss.test', $bendahara->email);
        $this->assertSame('ketua@gdss.test', $this->dm('ketua')->email);
    }

    public function test_validasi_nama_dan_nim(): void
    {
        $ketua = $this->dm('ketua');

        $this->actingAs($ketua)->post(route('profil.update'), ['nama' => ''])->assertSessionHasErrors('nama');
        $this->actingAs($ketua)->post(route('profil.update'), ['nama' => str_repeat('a', 61)])->assertSessionHasErrors('nama');
        $this->actingAs($ketua)->post(route('profil.update'), ['nama' => 'Ketua', 'nim' => '<script>'])->assertSessionHasErrors('nim');
        $this->actingAs($ketua)->post(route('profil.update'), ['nama' => 'Ketua', 'nim' => str_repeat('1', 21)])->assertSessionHasErrors('nim');

        $this->assertSame('Ketua Panitia', $ketua->fresh()->name);
    }

    public function test_nim_boleh_dikosongkan(): void
    {
        $ketua = $this->dm('ketua');
        $this->actingAs($ketua)->post(route('profil.update'), ['nama' => 'Ketua Panitia', 'nim' => '123']);
        $this->actingAs($ketua)->post(route('profil.update'), ['nama' => 'Ketua Panitia', 'nim' => ''])->assertSessionHasNoErrors();

        $this->assertNull($ketua->fresh()->nim);
    }

    public function test_unggah_foto_profil(): void
    {
        $ketua = $this->dm('ketua');

        $this->actingAs($ketua)
            ->post(route('profil.update'), ['nama' => 'Uji Profil', 'foto' => $this->png()])
            ->assertSessionHas('sukses');

        $ketua->refresh();
        $this->assertMatchesRegularExpression('/^uji-profil-[a-z0-9]{6}\.png$/', $ketua->foto);
        $this->assertFileExists(public_path(Avatar::FOLDER.'/'.$ketua->foto));
        $this->assertNotNull(Avatar::url($ketua->foto));

        $this->actingAs($ketua)->get(route('dashboard'))->assertSee('images/profil/'.$ketua->foto, false);
    }

    public function test_ganti_foto_menghapus_berkas_lama_dan_hapus_foto_mengosongkan(): void
    {
        $ketua = $this->dm('ketua');
        $this->actingAs($ketua)->post(route('profil.update'), ['nama' => 'Uji Profil', 'foto' => $this->png()]);
        $lama = $ketua->fresh()->foto;

        $this->actingAs($ketua)->post(route('profil.update'), ['nama' => 'Uji Profil', 'foto' => $this->png('baru.png')]);
        $baru = $ketua->fresh()->foto;
        $this->assertNotSame($lama, $baru);
        $this->assertFileDoesNotExist(public_path(Avatar::FOLDER.'/'.$lama));
        $this->assertFileExists(public_path(Avatar::FOLDER.'/'.$baru));

        $this->actingAs($ketua)->post(route('profil.update'), ['nama' => 'Uji Profil', 'hapus_foto' => 1]);
        $this->assertNull($ketua->fresh()->foto);
        $this->assertFileDoesNotExist(public_path(Avatar::FOLDER.'/'.$baru));
    }

    public function test_simpan_tanpa_foto_baru_mempertahankan_foto(): void
    {
        $ketua = $this->dm('ketua');
        $this->actingAs($ketua)->post(route('profil.update'), ['nama' => 'Uji Profil', 'foto' => $this->png()]);
        $berkas = $ketua->fresh()->foto;

        $this->actingAs($ketua)->post(route('profil.update'), ['nama' => 'Uji Profil', 'nim' => '777']);

        $this->assertSame($berkas, $ketua->fresh()->foto);
        $this->assertFileExists(public_path(Avatar::FOLDER.'/'.$berkas));
    }

    public function test_berkas_tidak_aman_atau_kebesaran_ditolak(): void
    {
        $ketua = $this->dm('ketua');

        foreach ([
            UploadedFile::fake()->createWithContent('uji.svg', '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"/>'),
            UploadedFile::fake()->createWithContent('uji.php', '<?php echo 1;'),
            UploadedFile::fake()->createWithContent('uji.png', 'ini bukan gambar'),
            UploadedFile::fake()->create('besar.png', 3000, 'image/png'),
        ] as $berkas) {
            $this->actingAs($ketua)->post(route('profil.update'), ['nama' => 'Uji Profil', 'foto' => $berkas])
                ->assertSessionHasErrors('foto');
        }

        $this->assertNull($ketua->fresh()->foto);
        $this->assertSame([], glob(public_path(Avatar::FOLDER.'/uji-*')) ?: []);
    }
}
