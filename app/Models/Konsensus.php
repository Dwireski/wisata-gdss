<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Konsensus extends Model
{
    protected $table = 'konsensus';

    protected $fillable = ['alternatif_id', 'total_borda', 'ranking_akhir', 'dijalankan_oleh'];

    public function alternatif(): BelongsTo
    {
        return $this->belongsTo(Alternatif::class);
    }

    public function penjalankan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dijalankan_oleh');
    }
}
