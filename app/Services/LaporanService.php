<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\HasilTopsis;
use App\Models\Konsensus;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use App\Support\Kesepakatan;
use Illuminate\Support\Collection;

/** Menyusun data untuk laporan PDF hasil GDSS. */
class LaporanService
{
    /**
     * @param  bool  $lengkap  true = untuk decision maker (dengan ranking dan nilai V tiap DM),
     *                         false = untuk publik (hanya hasil kelompok)
     * @return array<string,mixed>|null null jika konsensus belum dijalankan
     */
    public function data(bool $lengkap): ?array
    {
        $hasil = Konsensus::with(['alternatif', 'penjalankan'])->orderBy('ranking_akhir')->get();
        if ($hasil->isEmpty()) {
            return null;
        }

        $dms = User::orderByDesc('level')->orderBy('id')->get();
        $alternatifs = Alternatif::orderBy('kode')->get();
        $kriterias = Kriteria::orderBy('kode')->get();

        $rankingPerDm = [];
        $skor = [];
        foreach (HasilTopsis::all() as $h) {
            $rankingPerDm[$h->user_id][$h->alternatif_id] = (int) $h->ranking;
            $skor[$h->user_id][$h->alternatif_id] = (float) $h->skor;
        }
        $ks = Kesepakatan::ringkas($rankingPerDm, $hasil->pluck('alternatif_id')->all());

        return [
            'lengkap' => $lengkap,
            'hasil' => $hasil,
            'dms' => $dms,
            'kriterias' => $kriterias,
            'alternatifs' => $alternatifs,
            'rankingPerDm' => $lengkap ? $rankingPerDm : [],
            'skor' => $lengkap ? $skor : [],
            'status' => collect($ks['per_alt'])->map(fn (array $a) => $a['status'])->all(),
            'peringkat1' => collect($ks['per_alt'])->map(fn (array $a) => $a['peringkat1'])->all(),
            'maksBorda' => max(1, $alternatifs->count() * $dms->count()),
            'rataKriteria' => $this->rataKriteria($alternatifs, $kriterias),
            'penjalan' => $hasil->first()->penjalankan,
            'waktu' => $hasil->first()->created_at,
            'dicetak' => now(),
        ];
    }

    /**
     * Skor rata-rata kelompok (1-5) per destinasi per kriteria.
     *
     * @param  Collection<int, Alternatif>  $alternatifs
     * @param  Collection<int, Kriteria>  $kriterias
     * @return array<int, array<int, float|null>> [alternatif_id][kriteria_id] => skor rata-rata 1-5
     */
    public function rataKriteria(Collection $alternatifs, Collection $kriterias): array
    {
        $rata = Penilaian::selectRaw('alternatif_id, kriteria_id, AVG(nilai) as rata')
            ->groupBy('alternatif_id', 'kriteria_id')
            ->get()
            ->groupBy('alternatif_id');

        $hasil = [];
        foreach ($alternatifs as $a) {
            foreach ($kriterias as $k) {
                if ($k->sumber === 'dm') {
                    $v = $rata->get($a->id)?->firstWhere('kriteria_id', $k->id)?->rata;
                    $hasil[$a->id][$k->id] = $v === null ? null : round((float) $v, 1);
                } else {
                    $hasil[$a->id][$k->id] = (float) $a->skorAdmin($k->kode);
                }
            }
        }

        return $hasil;
    }
}
