<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // ketua | bendahara | koordinator
            $table->string('role', 20)->default('koordinator')->after('email');
            // level jabatan: makin besar makin tinggi (ketua = 3)
            $table->unsignedTinyInteger('level')->default(1)->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'level']);
        });
    }
};
