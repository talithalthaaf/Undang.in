<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hubungkan RSVP dengan tabel weddings
        Schema::table('rsvps', function (Blueprint $table) {
            $table->foreign('wedding_id')
                  ->references('id')
                  ->on('weddings');
        });

        // Hubungkan Guestbook dengan tabel weddings
        Schema::table('guestbooks', function (Blueprint $table) {
            $table->foreign('wedding_id')
                  ->references('id')
                  ->on('weddings');
        });
    }

    public function down(): void
    {
        Schema::table('rsvps', function (Blueprint $table) {
            $table->dropForeign(['wedding_id']);
        });

        Schema::table('guestbooks', function (Blueprint $table) {
            $table->dropForeign(['wedding_id']);
        });
    }
};
