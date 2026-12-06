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
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'fare_tier')) {
                $table->string('fare_tier')->default('Value')->after('class');
            }
            if (!Schema::hasColumn('bookings', 'meal_preference')) {
                $table->string('meal_preference')->nullable()->after('special_assistance');
            }
            if (!Schema::hasColumn('bookings', 'extra_baggage')) {
                $table->string('extra_baggage')->default('0kg')->after('meal_preference');
            }
            if (!Schema::hasColumn('bookings', 'payment_method')) {
                $table->string('payment_method')->default('Wallet')->after('extra_baggage');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['fare_tier', 'meal_preference', 'extra_baggage', 'payment_method']);
        });
    }
};
