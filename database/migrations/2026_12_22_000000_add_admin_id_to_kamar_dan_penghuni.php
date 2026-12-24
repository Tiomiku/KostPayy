<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kamar', function (Blueprint $table) {
            $table->unsignedBigInteger('admin_id')->nullable()->after('id');
            // Nomor kamar cukup unik per admin, bukan untuk semua admin
            $table->dropUnique('kamar_nomor_kamar_unique');
            $table->unique(['admin_id', 'nomor_kamar']);
        });

        Schema::table('penghuni', function (Blueprint $table) {
            $table->unsignedBigInteger('admin_id')->nullable()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('kamar', function (Blueprint $table) {
            $table->dropUnique(['admin_id', 'nomor_kamar']);
            $table->unique('nomor_kamar');
            $table->dropColumn(['admin_id']);
        });

        Schema::table('penghuni', function (Blueprint $table) {
            $table->dropColumn(['admin_id']);
        });
    }
};
