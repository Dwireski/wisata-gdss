<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilTopsis extends Model
{
    /** Nilai preferensi (V) TOPSIS dan peringkat tiap decision maker. */
    protected $table = 'hasil_topsis';

    protected $fillable = ['user_id', 'alternatif_id', 'skor', 'ranking'];

    protected $casts = [
        'skor' => 'float',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function alternatif(): BelongsTo
    {
        return $this->belongsTo(Alternatif::class);
    }
}
