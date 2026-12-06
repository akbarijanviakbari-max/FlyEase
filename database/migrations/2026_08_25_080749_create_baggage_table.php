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
        Schema::create('baggage', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id');
            $table->string('tag_number')->unique();
            $table->decimal('weight', 8, 2);
            $table->integer('number_of_bags')->default(1);
            $table->string('status')->default('Pending'); // Pending, Checked-in, Loaded, Unloaded, Issue, Lost
            $table->text('issues')->nullable();
            $table->decimal('excess_fee', 8, 2)->default(0.00);
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('baggage');
    }
};
