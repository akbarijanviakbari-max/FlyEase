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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flight_id'); 
            $table->unsignedBigInteger('user_id');
            $table->string('passenger_name');
            $table->string('passenger_email');
            $table->string('seat_number');
            $table->string('pnr_code')->unique();
            $table->string('class')->default('Economy');
            $table->string('boarding_status')->default('Awaiting');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
