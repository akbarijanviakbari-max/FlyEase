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
        Schema::create('baggage_policies', function (Blueprint $table) {
            $table->id();
            $table->string('class_name'); // Economy, Business, First
        $table->integer('cabin_weight'); // e.g., 7kg
        $table->integer('checkin_weight'); // e.g., 15kg
        $table->decimal('excess_fee_per_kg', 8, 2); // e.g., 500.00
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('baggage_policies');
    }
};
