<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\Konsensus;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use App\Support\Borda;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class KonsensusService
{
    public const MIN_DM = 3;

    public function __construct(private TopsisService $topsis) {}

    /** Decision maker berjabatan tertinggi (level terbesar). */
    public function ketua(): ?User
    {
        return User::orderByDesc('level')->orderBy('id')->first();
    }

    public function adalahKetua(User $user): bool
    {
        $ketua = $this->ketua();

        return $ketua !== null && $ketua->id === $user->id;
    }

    /** DM yang penilaiannya belum lengkap. */
    public function belumSelesai(): Collection
    {
        $alternatifIds = Alternatif::pluck('id')->all();
        $kriteriaDmIds = Kriteria::where('sumber', 'dm')->pluck('id')->all();
        $target = count($alternatifIds) * count($kriteriaDmIds);

        if ($target === 0) {
            return collect();
        }

        $altSet = array_flip($alternatifIds);
        $kriSet = array_flip($kriteriaDmIds);
        $terisiPerUser = [];

        foreach (Penilaian::select('user_id', 'alternatif_id', 'kriteria_id')->get() as $p) {
            if (isset($altSet[$p->alternatif_id], $kriSet[$p->kriteria_id])) {
                $terisiPerUser[$p->user_id] = ($terisiPerUser[$p->user_id] ?? 0) + 1;
            }
        }

        return User::orderBy('id')->get()
            ->filter(fn (User $u) => ($terisiPerUser[$u->id] ?? 0) < $target)
            ->values();
    }

    public function semuaSelesai(): bool
    {
        return User::count() >= self::MIN_DM && $this->belumSelesai()->isEmpty();
    }

    public function sudahDijalankan(): bool
    {
        return Konsensus::query()->exists();
    }

    /** Jalankan konsensus Borda Count dan simpan ke tabel konsensus. */
    public function jalankan(User $penjalan): void
    {
        if (! $this->adalahKetua($penjalan)) {
            throw new RuntimeException('Hanya Ketua yang dapat menjalankan konsensus.');
        }
        if (! $this->semuaSelesai()) {
            throw new RuntimeException('Semua decision maker harus selesai menilai.');
        }

        $rankingPerDm = [];
        foreach (User::orderBy('id')->get() as $dm) {
            $this->topsis->simpan($dm); // pastikan hasil_topsis mutakhir
            $hasil = $this->topsis->hitung($dm);
            $rankingPerDm[$dm->id] = array_map(fn (array $h) => $h['ranking'], $hasil);
        }

        $hasilAkhir = Borda::hitung($rankingPerDm, $this->ketua()->id);

        DB::transaction(function () use ($hasilAkhir, $penjalan) {
            Konsensus::query()->delete();

            foreach ($hasilAkhir as $altId => $h) {
                Konsensus::create([
                    'alternatif_id' => $altId,
                    'total_borda' => $h['total'],
                    'ranking_akhir' => $h['ranking'],
                    'dijalankan_oleh' => $penjalan->id,
                ]);
            }
        });
    }

    /** Hapus hasil konsensus sehingga penilaian dapat diubah kembali. */
    public function reset(): void
    {
        Konsensus::query()->delete();
    }
}
