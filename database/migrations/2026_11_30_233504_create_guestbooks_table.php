
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guestbooks', function (Blueprint $table) {
            $table->id();

            // Menghubungkan ucapan dengan undangan
            $table->unsignedBigInteger('wedding_id')->nullable();

            // Data ucapan dari tamu
            $table->string('nama_tamu', 100);
            $table->text('ucapan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guestbooks');
    }
};
