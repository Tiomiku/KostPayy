
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_links', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pembayaran_id')
                  ->constrained('pembayaran')
                  ->cascadeOnDelete();

            $table->string('token', 255)->unique();
            $table->string('url', 255);
            $table->dateTime('expired_at')->nullable();
            $table->string('status_link', 20)
                  ->default('Aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_links');
    }
};
