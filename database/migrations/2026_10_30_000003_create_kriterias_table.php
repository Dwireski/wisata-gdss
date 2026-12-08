<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriterias', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();      // C1..C5
            $table->string('nama');
            $table->decimal('bobot', 4, 2);            // total semua bobot = 1.00
            $table->string('jenis_asli', 10);          // cost | benefit (sebelum dikonversi ke skor)
            $table->string('sumber', 10);              // admin (C1,C2) | dm (C3,C4,C5)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriterias');
    }
};
