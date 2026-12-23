<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kode unik tiap admin untuk link/QR pendaftaran
        Schema::table('users', function (Blueprint $table) {
            $table->string('kode_daftar', 40)->nullable()->unique();
        });

        // Menghubungkan data penghuni dengan akun loginnya
        Schema::table('penghuni', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('penghuni', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['kode_daftar']);
            $table->dropColumn('kode_daftar');
        });
    }
};
