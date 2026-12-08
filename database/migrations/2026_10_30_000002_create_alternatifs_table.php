<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alternatifs', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();      // A1..A5
            $table->string('nama');                    // nama destinasi
            $table->string('moda');                    // moda transport standar dari Malang
            $table->unsignedInteger('transport_pp');   // Rp per orang
            $table->unsignedInteger('penginapan');     // Rp per orang
            $table->unsignedInteger('tiket_masuk');    // Rp per orang (3 wisata utama)
            $table->unsignedInteger('biaya');          // total = transport + penginapan + tiket
            $table->decimal('jam_tempuh', 5, 2);       // jam, door to door dari Malang
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alternatifs');
    }
};
