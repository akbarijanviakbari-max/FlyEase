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
            if (!Schema::hasColumn('bookings', 'checkin_status')) {
                $table->string('checkin_status')->default('Awaiting')->after('boarding_status');
            }
            if (!Schema::hasColumn('bookings', 'special_assistance')) {
                $table->string('special_assistance')->nullable()->after('checkin_status');
            }
        });

        Schema::table('flight', function (Blueprint $table) {
            if (!Schema::hasColumn('flight', 'delay_status')) {
                $table->string('delay_status')->nullable()->after('status');
            }
            if (!Schema::hasColumn('flight', 'flight_boarding_status')) {
                $table->string('flight_boarding_status')->default('Scheduled')->after('delay_status');
            }
            if (!Schema::hasColumn('flight', 'operational_notes')) {
                $table->text('operational_notes')->nullable()->after('flight_boarding_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['checkin_status', 'special_assistance']);
        });

        Schema::table('flight', function (Blueprint $table) {
            $table->dropColumn(['delay_status', 'flight_boarding_status', 'operational_notes']);
        });
    }
};
