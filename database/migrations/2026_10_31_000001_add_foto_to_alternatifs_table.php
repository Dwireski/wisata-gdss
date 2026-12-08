<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alternatifs', function (Blueprint $table) {
            // Nama berkas foto unggahan di public/images/destinasi (null = pakai foto bawaan atau gradasi).
            $table->string('foto')->nullable()->after('jam_tempuh');
        });
    }

    public function down(): void
    {
        Schema::table('alternatifs', function (Blueprint $table) {
            $table->dropColumn('foto');
        });
    }
};
