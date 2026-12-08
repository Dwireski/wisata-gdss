<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Services\TopsisService;
use App\Support\Topsis;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HasilTopsisController extends Controller
{
    /** Hasil TOPSIS pribadi: ranking, matriks skor, dan langkah perhitungan. */
    public function show(Request $request, TopsisService $topsis): View
    {
        $dm = $request->user();

        $matriks = $topsis->matriks($dm);
        $hasil = $matriks === null ? null : $topsis->hitung($dm);

        return view('hasil.saya', [
            'alternatifs' => Alternatif::orderBy('kode')->get()->keyBy('id'),
            'kriterias' => Kriteria::orderBy('kode')->get(),
            'matriks' => $matriks,
            'hasil' => $hasil,
            'bobot' => $topsis->bobot(),
            'ideal' => $hasil === null ? null : Topsis::ideal($hasil),
            'urut' => $hasil === null ? [] : collect($hasil)->sortBy('ranking')->all(),
        ]);
    }
}
