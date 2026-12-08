<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_saw', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('alternatif_id')->constrained()->cascadeOnDelete();
            $table->decimal('skor', 8, 4);
            $table->unsignedTinyInteger('ranking');
            $table->timestamps();

            $table->unique(['user_id', 'alternatif_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_saw');
    }
};
