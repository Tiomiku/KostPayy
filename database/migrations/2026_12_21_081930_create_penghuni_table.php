
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penghuni', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->string('no_telepon', 20);
            $table->string('email', 150)->nullable();
            $table->text('alamat')->nullable();
            $table->string('jenis_kelamin', 15)->nullable();
            $table->string('status_pendaftaran', 20)
                  ->default('Menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penghuni');
    }
};
