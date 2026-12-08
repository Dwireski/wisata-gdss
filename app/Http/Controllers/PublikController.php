<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\HasilTopsis;
use App\Models\Konsensus;
use App\Models\Kriteria;
use App\Models\User;
use App\Services\KonsensusService;
use App\Services\LaporanService;
use App\Support\Kesepakatan;
use Illuminate\View\View;

/**
 * Halaman publik (tanpa login, hanya baca).
 * Hanya menampilkan hasil kelompok. Hasil TOPSIS pribadi tiap DM, email, NIM, dan foto DM tidak ditampilkan.
 */
class PublikController extends Controller
{
    public function index(KonsensusService $konsensus, LaporanService $laporan): View
    {
        $dms = User::orderByDesc('level')->orderBy('id')->get();
        $alternatifs = Alternatif::orderBy('kode')->get();
        $kriterias = Kriteria::orderBy('kode')->get();
        $hasil = Konsensus::with('alternatif')->orderBy('ranking_akhir')->get();

        $data = [
            'dms' => $dms,
            'alternatifs' => $alternatifs,
            'kriterias' => $kriterias,
            'hasil' => $hasil,
            'selesai' => $dms->count() - $konsensus->belumSelesai()->count(),
            'n' => $alternatifs->count(),
            'ringkasan' => null,
            'rataKriteria' => [],
        ];

        if ($hasil->isNotEmpty()) {
            $rankingPerDm = [];
            foreach (HasilTopsis::all() as $h) {
                $rankingPerDm[$h->user_id][$h->alternatif_id] = (int) $h->ranking;
            }
            $ks = Kesepakatan::ringkas($rankingPerDm, $hasil->pluck('alternatif_id')->all());
            $juara = $hasil->first()->alternatif_id;
            $data['ringkasan'] = [
                'status' => $ks['per_alt'][$juara]['status'] ?? null,
                'peringkat1' => $ks['per_alt'][$juara]['peringkat1'] ?? 0,
                'jumlah_dm' => $ks['jumlah_dm'],
            ];
            $data['maksBorda'] = max(1, $alternatifs->count() * $dms->count());
            $data['rataKriteria'] = $laporan->rataKriteria($alternatifs, $kriterias);
            $data['waktu'] = $hasil->first()->created_at;
        }

        return view('publik.index', $data);
    }
}
