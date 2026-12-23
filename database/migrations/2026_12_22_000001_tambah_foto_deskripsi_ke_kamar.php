<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kamar', function (Blueprint $table) {
            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
            // Nomor kamar cukup unik per admin, bukan untuk semua admin
            $table->dropUnique('kamar_nomor_kamar_unique');
            $table->unique(['admin_id', 'nomor_kamar']);
        });
    }

    public function down(): void
    {
        Schema::table('kamar', function (Blueprint $table) {
            $table->dropUnique(['admin_id', 'nomor_kamar']);
            $table->unique('nomor_kamar');
            $table->dropColumn(['foto', 'deskripsi']);
        });
    }
};
