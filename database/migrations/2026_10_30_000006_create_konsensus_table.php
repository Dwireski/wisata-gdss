<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsensus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alternatif_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('total_borda');
            $table->unsignedTinyInteger('ranking_akhir');
            $table->foreignId('dijalankan_oleh')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsensus');
    }
};
