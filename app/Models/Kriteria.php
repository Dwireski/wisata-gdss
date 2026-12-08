<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    protected $table = 'kriterias';

    protected $fillable = ['kode', 'nama', 'bobot', 'jenis_asli', 'sumber'];

    protected $casts = [
        'bobot' => 'float',
    ];
}
