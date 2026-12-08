<?php

use App\Models\User;
use App\Services\TopsisService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Metode penilaian individual diganti dari SAW ke TOPSIS.
 * - tabel hasil_saw diganti nama menjadi hasil_topsis (kolom skor = nilai preferensi V)
 * - hasil konsensus lama dihapus karena dihitung dari ranking SAW (Ketua harus menjalankan ulang)
 * - penilaian C3-C5 para DM TIDAK dihapus; hasil TOPSIS tiap DM yang sudah lengkap dihitung ulang
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hasil_saw') && ! Schema::hasTable('hasil_topsis')) {
            Schema::rename('hasil_saw', 'hasil_topsis');
        }

        DB::table('hasil_topsis')->delete();
        DB::table('konsensus')->delete();

        $service = app(TopsisService::class);
        foreach (User::orderBy('id')->get() as $dm) {
            $service->simpan($dm); // tidak melakukan apa-apa jika penilaian belum lengkap
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hasil_topsis') && ! Schema::hasTable('hasil_saw')) {
            Schema::rename('hasil_topsis', 'hasil_saw');
        }
    }
};
