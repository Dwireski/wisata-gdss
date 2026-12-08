<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Konsensus;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Services\KonsensusService;
use App\Services\TopsisService;
use App\Support\Avatar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilController extends Controller
{
    /** Halaman profil pengguna yang sedang masuk. */
    public function show(Request $request, KonsensusService $konsensus, TopsisService $topsis): View
    {
        $user = $request->user();

        $target = Alternatif::count() * Kriteria::where('sumber', 'dm')->count();
        $terisi = Penilaian::where('user_id', $user->id)->count();

        $hasil = $topsis->hitung($user);   // null jika penilaian belum lengkap
        $pilihan = null;
        if ($hasil !== null) {
            $idTop = collect($hasil)->sortBy('ranking')->keys()->first();
            $pilihan = ['alt' => Alternatif::find($idTop), 'skor' => $hasil[$idTop]['skor']];
        }

        return view('profil.show', [
            'user' => $user,
            'adalahKetua' => $konsensus->adalahKetua($user),
            'terisi' => $terisi,
            'target' => $target,
            'persen' => $target > 0 ? min(100, (int) round($terisi / $target * 100)) : 0,
            'lengkap' => $hasil !== null,
            'pilihan' => $pilihan,
            'keputusan' => Konsensus::with('alternatif')->orderBy('ranking_akhir')->first()?->alternatif,
            'terkunci' => $konsensus->sudahDijalankan(),
        ]);
    }

    public function edit(Request $request): View
    {
        return view('profil.edit', ['user' => $request->user()]);
    }

    /** Hanya nama, NIM, dan foto yang dapat diubah; email, jabatan, dan level tidak. */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:60'],
            'nim' => ['nullable', 'string', 'max:20', 'regex:/^[0-9A-Za-z.\-\/]+$/'],
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=6000,max_height=6000'],
            'hapus_foto' => ['nullable', 'boolean'],
        ], [
            'nim.regex' => 'NIM hanya boleh berisi huruf, angka, titik, garis miring, atau tanda hubung.',
            'foto.file' => 'Foto harus berupa berkas gambar.',
            'foto.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'foto.dimensions' => 'Dimensi foto maksimal 6000 x 6000 piksel.',
        ], ['nama' => 'nama', 'nim' => 'NIM']);

        $isi = ['name' => $data['nama'], 'nim' => $data['nim'] ?? null];

        $lama = $user->foto;
        if ($request->hasFile('foto')) {
            $isi['foto'] = Avatar::simpan($request->file('foto'), $data['nama']);
            Avatar::hapus($lama);
        } elseif ($request->boolean('hapus_foto')) {
            $isi['foto'] = null;
            Avatar::hapus($lama);
        }

        // forceFill: kolom foto/nim tidak perlu masuk $fillable pada model User.
        $user->forceFill($isi)->save();

        return redirect()->route('profil.show')->with('sukses', 'Profil berhasil diperbarui.');
    }
}
