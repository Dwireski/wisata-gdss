<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\HasilTopsis;
use App\Models\Konsensus;
use App\Models\User;
use App\Services\KonsensusService;
use App\Support\Kesepakatan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HasilAkhirController extends Controller
{
    /** Hasil konsensus yang dapat dilihat semua decision maker. */
    public function show(Request $request, KonsensusService $konsensus): View
    {
        $user = $request->user();
        $dms = User::orderByDesc('level')->orderBy('id')->get();
        $hasil = Konsensus::with(['alternatif', 'penjalankan'])->orderBy('ranking_akhir')->get();
        $n = Alternatif::count();

        // Peringkat, poin, dan nilai preferensi TOPSIS tiap DM dari hasil TOPSIS pribadi.
        $peringkat = [];
        $skor = [];
        $rankingPerDm = [];
        foreach (HasilTopsis::all() as $h) {
            $peringkat[$h->user_id][$h->alternatif_id] = [
                'ranking' => (int) $h->ranking,
                'poin' => $n + 1 - (int) $h->ranking,
            ];
            $skor[$h->user_id][$h->alternatif_id] = (float) $h->skor;
            $rankingPerDm[$h->user_id][$h->alternatif_id] = (int) $h->ranking;
        }

        return view('hasil.akhir', [
            'hasil' => $hasil,
            'dms' => $dms,
            'peringkat' => $peringkat,
            'skor' => $skor,
            'kesepakatan' => Kesepakatan::ringkas($rankingPerDm, $hasil->pluck('alternatif_id')->all()),
            'maksBorda' => $n * max(1, count($rankingPerDm)),
            'n' => $n,
            'penjalan' => $hasil->first()?->penjalankan,
            'waktu' => $hasil->first()?->created_at,
            'selesai' => $dms->count() - $konsensus->belumSelesai()->count(),
            'semuaSelesai' => $konsensus->semuaSelesai(),
            'adalahKetua' => $konsensus->adalahKetua($user),
        ]);
    }
}
