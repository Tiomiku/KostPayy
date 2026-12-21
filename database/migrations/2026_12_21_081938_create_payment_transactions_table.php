
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pembayaran_id')
                  ->constrained('pembayaran')
                  ->restrictOnDelete();

            $table->foreignId('admin_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->string('metode', 30);
            $table->string('reference_id', 100)
                  ->nullable()
                  ->unique();

            $table->decimal('jumlah_bayar', 12, 2);

            $table->string('bukti_transfer', 255)
                  ->nullable();

            $table->string('status_transaksi', 30)
                  ->default('Menunggu');

            $table->dateTime('tanggal_transaksi')
                  ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
