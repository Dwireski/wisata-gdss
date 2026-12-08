<?php

namespace App\Models;

use App\Support\Skor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use InvalidArgumentException;

class Alternatif extends Model
{
    /** Folder foto di dalam public/. */
    public const FOLDER = 'images/destinasi';

    protected $table = 'alternatifs';

    protected $fillable = [
        'kode', 'nama', 'moda', 'transport_pp', 'penginapan', 'tiket_masuk', 'biaya', 'jam_tempuh', 'foto',
    ];

    protected $casts = [
        'jam_tempuh' => 'float',
    ];

    /** Skor C1 (1-5) dari total biaya. */
    public function getSkorBiayaAttribute(): int
    {
        return Skor::konversi((float) $this->biaya, config('gdss.skala_biaya'));
    }

    /** Skor C2 (1-5) dari jam tempuh door to door. */
    public function getSkorJamAttribute(): int
    {
        return Skor::konversi((float) $this->jam_tempuh, config('gdss.skala_jam'));
    }

    /** Skor kriteria yang bersumber dari data destinasi (C1/C2). */
    public function skorAdmin(string $kode): int
    {
        return match ($kode) {
            'C1' => $this->skor_biaya,
            'C2' => $this->skor_jam,
            default => throw new InvalidArgumentException("Kriteria admin tidak dikenal: {$kode}"),
        };
    }

    /**
     * URL foto destinasi, atau null jika belum ada.
     * Urutan: foto unggahan Ketua, lalu foto bawaan bernama slug destinasi (mis. bali.jpg).
     */
    public function getFotoUrlAttribute(): ?string
    {
        $kandidat = [];
        if ($this->foto) {
            $kandidat[] = basename($this->foto);
        }
        $slug = Str::slug((string) $this->nama);
        if ($slug !== '') {
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ekstensi) {
                $kandidat[] = $slug.'.'.$ekstensi;
            }
        }

        foreach ($kandidat as $berkas) {
            $path = public_path(self::FOLDER.'/'.$berkas);
            if (is_file($path)) {
                return asset(self::FOLDER.'/'.$berkas).'?v='.filemtime($path);
            }
        }

        return null;
    }

    public function penilaians(): HasMany
    {
        return $this->hasMany(Penilaian::class);
    }
}
