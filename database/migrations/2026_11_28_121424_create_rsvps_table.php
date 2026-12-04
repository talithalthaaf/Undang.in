
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();

            // Menghubungkan RSVP dengan undangan
            $table->unsignedBigInteger('wedding_id')->nullable();

            // Data konfirmasi kehadiran tamu
            $table->string('nama_tamu', 100);
            $table->enum('status_kehadiran', ['hadir', 'tidak_hadir']);
            $table->unsignedTinyInteger('jumlah_tamu')->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rsvps');
    }
};
