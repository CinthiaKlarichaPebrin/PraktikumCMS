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
            Schema::create('reservations', function (Blueprint $table) {
            $table->id('id_reservation');
            $table->unsignedBigInteger('id_guest');
            $table->unsignedBigInteger('id_staff');
            $table->date('tanggal_reservation');
            $table->date('tanggal_checkin');
            $table->date('tanggal_checkout');
            $table->string('status_reservation', 20);
            $table->double('total_harga');
            $table->timestamps();

            
            $table->foreign('ID_GUEST')->references('ID_GUEST')->on('guests')->onDelete('cascade');
            $table->foreign('ID_STAFF')->references('ID_STAFF')->on('staffs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
