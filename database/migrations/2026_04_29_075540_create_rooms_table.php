<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
            Schema::create('rooms', function (Blueprint $table) {
            $table->id('id_room');
            $table->string('tipe_room', 50);
            $table->double('harga_permalam');
            $table->integer('kapasitas');
            $table->string('fasilitas', 100);
            $table->integer('lantai_room');
            $table->string('view_room', 100);
            $table->string('status_room', 20)->default('Tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
