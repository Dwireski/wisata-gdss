<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class FotoTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private string $tempPublic = '';

    /** PNG 1x1 yang valid, supaya tes tidak bergantung pada ekstensi GD. */
    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();

        $this->tempPublic = storage_path('framework/testing/public-foto-'.uniqid());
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

    private function ketua(): User
    {
        return User::where('email', 'ketua@gdss.test')->firstOrFail();
    }

    private function png(string $nama = 'foto.png'): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($nama, base64_decode(self::PNG));
    }

    private function dataBaru(array $timpa = []): array
    {
        return array_merge([
            'nama' => 'Uji Unggah',
            'moda' => 'Kereta',
            'transport_pp' => 400000,
            'penginapan' => 200000,
            'tiket_masuk' => 50000,
            'jam_tempuh' => 5.5,
        ], $timpa);
    }

    private function buatAlternatif(string $nama, string $kode): Alternatif
    {
        return Alternatif::create([
            'kode' => $kode, 'nama' => $nama, 'moda' => 'Kereta', 'transport_pp' => 1, 'penginapan' => 1,
            'tiket_masuk' => 1, 'biaya' => 3, 'jam_tempuh' => 1,
        ]);
    }

    private function letakkanFotoBawaan(string $namaBerkas): void
    {
        @mkdir(public_path(Alternatif::FOLDER), 0777, true);
        file_put_contents(public_path(Alternatif::FOLDER.'/'.$namaBerkas), base64_decode(self::PNG));
    }

    public function test_foto_bawaan_dikenali_dari_nama_destinasi(): void
    {
        $this->letakkanFotoBawaan('uji-konvensi.png');

        $ada = $this->buatAlternatif('Uji Konvensi', 'A6');
        $tidak = $this->buatAlternatif('Uji Tanpa Foto', 'A7');

        $this->assertNotNull($ada->foto_url);
        $this->assertStringContainsString('images/destinasi/uji-konvensi.png', $ada->foto_url);
        $this->assertNull($tidak->foto_url);
    }

    public function test_halaman_menampilkan_foto_atau_gradasi_cadangan(): void
    {
        $this->letakkanFotoBawaan('uji-konvensi.png');
        $this->buatAlternatif('Uji Konvensi', 'A6');
        $this->buatAlternatif('Uji Tanpa Foto', 'A7');

        $this->actingAs($this->ketua())->get(route('dashboard'))
            ->assertOk()
            ->assertSee('images/destinasi/uji-konvensi.png', false)
            ->assertSee('foto-fallback', false)
            ->assertSee('aria-label="Uji Tanpa Foto"', false);
    }

    public function test_halaman_masuk_menampilkan_kolase_destinasi(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('class="collage"', false)
            ->assertSee('Bali');
    }

    public function test_ketua_mengunggah_foto_saat_menambah_destinasi(): void
    {
        $this->actingAs($this->ketua())
            ->post(route('destinasi.store'), $this->dataBaru(['foto' => $this->png()]))
            ->assertRedirect(route('destinasi.index'))
            ->assertSessionHas('sukses');

        $a = Alternatif::where('nama', 'Uji Unggah')->firstOrFail();
        $this->assertNotNull($a->foto);
        $this->assertMatchesRegularExpression('/^uji-unggah-[a-z0-9]{6}\.png$/', $a->foto);
        $this->assertFileExists(public_path(Alternatif::FOLDER.'/'.$a->foto));
        $this->assertNotNull($a->foto_url);
    }

    public function test_foto_bersifat_opsional(): void
    {
        $this->actingAs($this->ketua())
            ->post(route('destinasi.store'), $this->dataBaru(['nama' => 'Uji Tanpa Unggah']))
            ->assertSessionHasNoErrors();

        $this->assertNull(Alternatif::where('nama', 'Uji Tanpa Unggah')->first()->foto);
    }

    public function test_berkas_tidak_aman_atau_kebesaran_ditolak(): void
    {
        $ketua = $this->ketua();

        $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru([
            'foto' => UploadedFile::fake()->createWithContent('uji.svg', '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"/>'),
        ]))->assertSessionHasErrors('foto');

        $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru([
            'foto' => UploadedFile::fake()->createWithContent('uji.php', '<?php echo 1;'),
        ]))->assertSessionHasErrors('foto');

        $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru([
            'foto' => UploadedFile::fake()->createWithContent('uji.png', 'ini bukan gambar'),
        ]))->assertSessionHasErrors('foto');

        $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru([
            'foto' => UploadedFile::fake()->create('besar.png', 3000, 'image/png'),
        ]))->assertSessionHasErrors('foto');

        $this->assertSame(5, Alternatif::count());
        $this->assertSame([], glob(public_path(Alternatif::FOLDER.'/uji-*')) ?: []);
    }

    public function test_mengganti_foto_menghapus_berkas_lama(): void
    {
        $ketua = $this->ketua();
        $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru(['foto' => $this->png()]));
        $a = Alternatif::where('nama', 'Uji Unggah')->firstOrFail();
        $lama = $a->foto;

        $this->actingAs($ketua)
            ->put(route('destinasi.update', $a), $this->dataBaru(['foto' => $this->png('baru.png')]))
            ->assertSessionHas('sukses');

        $a->refresh();
        $this->assertNotSame($lama, $a->foto);
        $this->assertFileDoesNotExist(public_path(Alternatif::FOLDER.'/'.$lama));
        $this->assertFileExists(public_path(Alternatif::FOLDER.'/'.$a->foto));
    }

    public function test_hapus_foto_mengembalikan_ke_bawaan(): void
    {
        $ketua = $this->ketua();
        $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru(['foto' => $this->png()]));
        $a = Alternatif::where('nama', 'Uji Unggah')->firstOrFail();
        $berkas = $a->foto;

        $this->actingAs($ketua)
            ->put(route('destinasi.update', $a), $this->dataBaru(['hapus_foto' => 1]))
            ->assertSessionHas('sukses');

        $this->assertNull($a->fresh()->foto);
        $this->assertFileDoesNotExist(public_path(Alternatif::FOLDER.'/'.$berkas));
    }

    public function test_ubah_tanpa_foto_baru_mempertahankan_foto_lama(): void
    {
        $ketua = $this->ketua();
        $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru(['foto' => $this->png()]));
        $a = Alternatif::where('nama', 'Uji Unggah')->firstOrFail();
        $berkas = $a->foto;

        $this->actingAs($ketua)->put(route('destinasi.update', $a), $this->dataBaru(['moda' => 'Pesawat']));

        $this->assertSame($berkas, $a->fresh()->foto);
        $this->assertFileExists(public_path(Alternatif::FOLDER.'/'.$berkas));
    }

    public function test_menghapus_destinasi_ikut_menghapus_berkas_unggahan(): void
    {
        $ketua = $this->ketua();
        $this->actingAs($ketua)->post(route('destinasi.store'), $this->dataBaru(['foto' => $this->png()]));
        $a = Alternatif::where('nama', 'Uji Unggah')->firstOrFail();
        $berkas = $a->foto;

        $this->actingAs($ketua)->delete(route('destinasi.destroy', $a))->assertSessionHas('sukses');

        $this->assertFileDoesNotExist(public_path(Alternatif::FOLDER.'/'.$berkas));
    }

    public function test_bukan_ketua_tidak_bisa_mengunggah(): void
    {
        $bendahara = User::where('email', 'bendahara@gdss.test')->firstOrFail();

        $this->actingAs($bendahara)
            ->post(route('destinasi.store'), $this->dataBaru(['foto' => $this->png()]))
            ->assertForbidden();

        $this->assertSame([], glob(public_path(Alternatif::FOLDER.'/uji-*')) ?: []);
    }

    public function test_form_destinasi_punya_kolom_unggah_foto(): void
    {
        $this->actingAs($this->ketua())->get(route('destinasi.index'))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="foto"', false);
    }
}
