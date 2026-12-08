<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\HasilTopsis;
use App\Models\Penilaian;
use App\Models\User;
use App\Services\KonsensusService;
use App\Services\TopsisService;
use App\Support\KodeAlternatif;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Kelola destinasi (alternatif) - khusus Ketua. Skor C1/C2 dihitung otomatis dari data. */
class DestinasiController extends Controller
{
    public const MAKS = 9;

    public const MIN = 2;

    private const KOLOM = ['nama', 'moda', 'transport_pp', 'penginapan', 'tiket_masuk', 'jam_tempuh'];

    public function __construct(
        private KonsensusService $konsensus,
        private TopsisService $topsis,
    ) {}

    public function index(Request $request): View
    {
        $this->hanyaKetua($request);

        return view('destinasi.index', [
            'alternatifs' => Alternatif::orderBy('kode')->get(),
            'terkunci' => $this->konsensus->sudahDijalankan(),
            'adaPenilaian' => Penilaian::query()->exists(),
            'maks' => self::MAKS,
            'min' => self::MIN,
            'skalaBiaya' => config('gdss.skala_biaya'),
            'skalaJam' => config('gdss.skala_jam'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->hanyaKetua($request);
        if ($tolak = $this->tolakJikaTerkunci()) {
            return $tolak;
        }

        $kode = KodeAlternatif::berikut(Alternatif::pluck('kode')->all(), self::MAKS);
        if ($kode === null) {
            return redirect()->route('destinasi.index')
                ->with('peringatan', 'Jumlah destinasi sudah mencapai batas maksimum ('.self::MAKS.').');
        }

        $data = $request->validate($this->aturan(), $this->pesan(), $this->nama());

        $isi = Arr::only($data, self::KOLOM);
        $isi['kode'] = $kode;
        $isi['biaya'] = $this->biaya($isi);
        $isi['foto'] = $this->simpanFoto($request, $isi['nama']);
        Alternatif::create($isi);

        return redirect()->route('destinasi.index')->with('sukses', "Destinasi {$isi['nama']} ditambahkan sebagai {$kode}.");
    }

    public function edit(Request $request, Alternatif $alternatif): View|RedirectResponse
    {
        $this->hanyaKetua($request);
        if ($tolak = $this->tolakJikaTerkunci()) {
            return $tolak;
        }

        return view('destinasi.edit', ['alt' => $alternatif]);
    }

    public function update(Request $request, Alternatif $alternatif): RedirectResponse
    {
        $this->hanyaKetua($request);
        if ($tolak = $this->tolakJikaTerkunci()) {
            return $tolak;
        }

        $data = $request->validate($this->aturan($alternatif), $this->pesan(), $this->nama());

        $isi = Arr::only($data, self::KOLOM);
        $isi['biaya'] = $this->biaya($isi);

        $lama = $alternatif->foto;
        if ($request->hasFile('foto')) {
            $isi['foto'] = $this->simpanFoto($request, $isi['nama']);
            $this->hapusBerkas($lama);
        } elseif ($request->boolean('hapus_foto')) {
            $isi['foto'] = null;
            $this->hapusBerkas($lama);
        }

        $alternatif->update($isi);
        $this->sinkronkanHasilTopsis();

        return redirect()->route('destinasi.index')->with('sukses', "Destinasi {$alternatif->nama} diperbarui.");
    }

    public function destroy(Request $request, Alternatif $alternatif): RedirectResponse
    {
        $this->hanyaKetua($request);
        if ($tolak = $this->tolakJikaTerkunci()) {
            return $tolak;
        }

        if (Alternatif::count() <= self::MIN) {
            return redirect()->route('destinasi.index')
                ->with('peringatan', 'Minimal harus ada '.self::MIN.' destinasi.');
        }

        $nama = $alternatif->nama;
        $foto = $alternatif->foto;
        DB::transaction(function () use ($alternatif) {
            Penilaian::where('alternatif_id', $alternatif->id)->delete();
            HasilTopsis::where('alternatif_id', $alternatif->id)->delete();
            $alternatif->delete();
        });
        $this->sinkronkanHasilTopsis();
        $this->hapusBerkas($foto);

        return redirect()->route('destinasi.index')->with('sukses', "Destinasi {$nama} dihapus.");
    }

    private function hanyaKetua(Request $request): void
    {
        abort_unless($this->konsensus->adalahKetua($request->user()), 403, 'Hanya Ketua yang dapat mengelola destinasi.');
    }

    private function tolakJikaTerkunci(): ?RedirectResponse
    {
        if ($this->konsensus->sudahDijalankan()) {
            return redirect()->route('destinasi.index')
                ->with('peringatan', 'Konsensus sudah dijalankan. Reset konsensus dulu untuk mengubah destinasi.');
        }

        return null;
    }

    private function aturan(?Alternatif $alt = null): array
    {
        $rupiah = ['required', 'integer', 'between:0,100000000'];

        return [
            'nama' => ['required', 'string', 'max:60', Rule::unique('alternatifs', 'nama')->ignore($alt?->id)],
            'moda' => ['required', 'string', 'max:60'],
            'transport_pp' => $rupiah,
            'penginapan' => $rupiah,
            'tiket_masuk' => $rupiah,
            'jam_tempuh' => ['required', 'numeric', 'between:0.1,99'],
            // Hanya gambar rasterisasi (SVG sengaja tidak diizinkan), maks. 2 MB dan 6000 x 6000 piksel.
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=6000,max_height=6000'],
            'hapus_foto' => ['nullable', 'boolean'],
        ];
    }

    private function pesan(): array
    {
        return [
            'foto.file' => 'Foto harus berupa berkas gambar.',
            'foto.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'foto.dimensions' => 'Dimensi foto maksimal 6000 x 6000 piksel.',
        ];
    }

    private function nama(): array
    {
        return [
            'nama' => 'nama destinasi',
            'moda' => 'moda transport',
            'transport_pp' => 'transport PP',
            'penginapan' => 'penginapan',
            'tiket_masuk' => 'tiket masuk',
            'jam_tempuh' => 'jam tempuh',
            'foto' => 'foto',
        ];
    }

    private function biaya(array $d): int
    {
        return (int) $d['transport_pp'] + (int) $d['penginapan'] + (int) $d['tiket_masuk'];
    }

    /** Simpan foto unggahan ke public/images/destinasi dengan nama buatan sendiri; kembalikan nama berkas. */
    private function simpanFoto(Request $request, string $nama): ?string
    {
        if (! $request->hasFile('foto')) {
            return null;
        }

        $berkas = $request->file('foto');
        File::ensureDirectoryExists(public_path(Alternatif::FOLDER));
        $namaBerkas = Str::slug($nama).'-'.Str::lower(Str::random(6)).'.'.$berkas->extension();
        $berkas->move(public_path(Alternatif::FOLDER), $namaBerkas);

        return $namaBerkas;
    }

    private function sinkronkanHasilTopsis(): void
    {
        foreach (User::orderBy('id')->get() as $dm) {
            $this->topsis->simpan($dm);
        }
    }

    /** Hapus berkas foto unggahan (hanya yang tercatat di database, bukan foto bawaan). */
    private function hapusBerkas(?string $nama): void
    {
        if (! $nama) {
            return;
        }
        $path = public_path(Alternatif::FOLDER.'/'.basename($nama));
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
