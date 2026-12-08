<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Services\KonsensusService;
use App\Services\TopsisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenilaianController extends Controller
{
    private function terkunci(): RedirectResponse
    {
        return redirect()->route('dashboard')->with(
            'peringatan',
            'Penilaian dikunci karena konsensus sudah dijalankan. Minta Ketua mereset konsensus untuk mengubahnya.'
        );
    }

    /** Tampilkan form; terisi otomatis jika DM pernah menyimpan nilai. */
    public function edit(Request $request, KonsensusService $konsensus): View|RedirectResponse
    {
        if ($konsensus->sudahDijalankan()) {
            return $this->terkunci();
        }

        $alternatifs = Alternatif::orderBy('kode')->get();
        $kriterias = Kriteria::where('sumber', 'dm')->orderBy('kode')->get();

        $nilai = [];
        Penilaian::where('user_id', $request->user()->id)->get()
            ->each(function (Penilaian $p) use (&$nilai) {
                $nilai[$p->alternatif_id][$p->kriteria_id] = $p->nilai;
            });

        return view('penilaian.form', compact('alternatifs', 'kriterias', 'nilai'));
    }

    /** Simpan (atau perbarui) semua nilai C3-C5 milik DM yang sedang login. */
    public function update(Request $request, TopsisService $topsis, KonsensusService $konsensus): RedirectResponse
    {
        if ($konsensus->sudahDijalankan()) {
            return $this->terkunci();
        }

        $alternatifs = Alternatif::orderBy('kode')->get();
        $kriterias = Kriteria::where('sumber', 'dm')->orderBy('kode')->get();

        $aturan = [];
        $atribut = [];
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $kri) {
                $kunci = "nilai.{$alt->id}.{$kri->id}";
                $aturan[$kunci] = ['required', 'integer', 'between:1,5'];
                $atribut[$kunci] = "{$alt->nama} - {$kri->nama}";
            }
        }

        $data = $request->validate($aturan, [
            'required' => 'Nilai untuk :attribute belum diisi.',
            'integer' => 'Nilai untuk :attribute harus berupa angka.',
            'between' => 'Nilai untuk :attribute harus antara 1 dan 5.',
        ], $atribut);

        DB::transaction(function () use ($data, $request, $alternatifs, $kriterias) {
            foreach ($alternatifs as $alt) {
                foreach ($kriterias as $kri) {
                    Penilaian::updateOrCreate(
                        [
                            'user_id' => $request->user()->id,
                            'alternatif_id' => $alt->id,
                            'kriteria_id' => $kri->id,
                        ],
                        ['nilai' => (int) $data['nilai'][$alt->id][$kri->id]]
                    );
                }
            }
        });

        // Hitung ulang TOPSIS pribadi dan simpan ke hasil_topsis (dipakai konsensus).
        $topsis->simpan($request->user());

        return redirect()->route('dashboard')->with('sukses', 'Penilaian berhasil disimpan.');
    }
}
