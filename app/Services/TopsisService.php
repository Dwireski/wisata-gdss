<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\HasilTopsis;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use App\Support\Topsis;
use Illuminate\Support\Facades\DB;

class TopsisService
{
    /**
     * Matriks skor 1-5 milik satu DM: [alternatifId => [kriteriaId => skor]].
     * C1/C2 dari data admin, C3-C5 dari penilaian DM. Null jika penilaian belum lengkap.
     */
    public function matriks(User $dm): ?array
    {
        $alternatifs = Alternatif::orderBy('kode')->get();
        $kriterias = Kriteria::orderBy('kode')->get();

        $nilai = Penilaian::where('user_id', $dm->id)->get()
            ->groupBy('alternatif_id')
            ->map(fn ($grup) => $grup->pluck('nilai', 'kriteria_id')->all())
            ->all();

        $matriks = [];
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $kri) {
                if ($kri->sumber === 'admin') {
                    $skor = $alt->skorAdmin($kri->kode);
                } else {
                    $skor = $nilai[$alt->id][$kri->id] ?? null;
                    if ($skor === null) {
                        return null;
                    }
                }
                $matriks[$alt->id][$kri->id] = (int) $skor;
            }
        }

        return $matriks;
    }

    /** [kriteriaId => bobot], urut kode kriteria. */
    public function bobot(): array
    {
        return Kriteria::orderBy('kode')->get()
            ->mapWithKeys(fn (Kriteria $k) => [$k->id => (float) $k->bobot])
            ->all();
    }

    /** Hasil TOPSIS satu DM, atau null jika penilaian belum lengkap. */
    public function hitung(User $dm): ?array
    {
        $matriks = $this->matriks($dm);

        return $matriks === null ? null : Topsis::hitung($matriks, $this->bobot());
    }

    /** Hitung lalu simpan ke tabel hasil_topsis (menggantikan hasil lama DM tersebut). */
    public function simpan(User $dm): void
    {
        $hasil = $this->hitung($dm);
        if ($hasil === null) {
            return;
        }

        DB::transaction(function () use ($dm, $hasil) {
            HasilTopsis::where('user_id', $dm->id)->delete();

            foreach ($hasil as $altId => $h) {
                HasilTopsis::create([
                    'user_id' => $dm->id,
                    'alternatif_id' => $altId,
                    'skor' => round($h['skor'], 4),
                    'ranking' => $h['ranking'],
                ]);
            }
        });
    }
}
