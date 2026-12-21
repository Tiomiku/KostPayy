
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyewaan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penghuni_id')
                  ->constrained('penghuni')
                  ->restrictOnDelete();

            $table->foreignId('kamar_id')
                  ->constrained('kamar')
                  ->restrictOnDelete();

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('jenis_sewa', 20);
            $table->decimal('harga_sewa', 12, 2);
            $table->string('status_sewa', 20)
                  ->default('Aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyewaan');
    }
};
