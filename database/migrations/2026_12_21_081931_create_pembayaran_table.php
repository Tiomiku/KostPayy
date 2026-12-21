
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

Schema::create('pembayaran', function (Blueprint $table) {
    $table->id();

    $table->foreignId('penyewaan_id')
          ->constrained('penyewaan')
          ->restrictOnDelete();

    $table->string('kode_invoice', 40)->unique();
    $table->date('periode_mulai');
    $table->date('periode_selesai');
    $table->date('tanggal_jatuh_tempo');
    $table->decimal('jumlah_tagihan', 12, 2);

    $table->string('status_bayar', 30)
          ->default('Belum Bayar');

    $table->dateTime('tanggal_lunas')->nullable();

    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
