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
            if (!Schema::hasColumn('bookings', 'is_connecting')) {
                $table->boolean('is_connecting')->default(false)->after('flight_id');
            }
            if (!Schema::hasColumn('bookings', 'second_flight_id')) {
                $table->unsignedBigInteger('second_flight_id')->nullable()->after('is_connecting');
            }
            if (!Schema::hasColumn('bookings', 'second_seat_number')) {
                $table->string('second_seat_number')->nullable()->after('seat_number');
            }
            if (!Schema::hasColumn('bookings', 'layover_airport_id')) {
                $table->unsignedBigInteger('layover_airport_id')->nullable()->after('second_flight_id');
            }
            if (!Schema::hasColumn('bookings', 'layover_duration')) {
                $table->string('layover_duration')->nullable()->after('layover_airport_id');
            }
            if (!Schema::hasColumn('bookings', 'total_journey_time')) {
                $table->string('total_journey_time')->nullable()->after('layover_duration');
            }
            if (!Schema::hasColumn('bookings', 'leg1_fare')) {
                $table->decimal('leg1_fare', 10, 2)->nullable()->after('price_paid');
            }
            if (!Schema::hasColumn('bookings', 'leg2_fare')) {
                $table->decimal('leg2_fare', 10, 2)->nullable()->after('leg1_fare');
            }
            if (!Schema::hasColumn('bookings', 'taxes_amount')) {
                $table->decimal('taxes_amount', 10, 2)->nullable()->after('leg2_fare');
            }
            if (!Schema::hasColumn('bookings', 'service_fee')) {
                $table->decimal('service_fee', 10, 2)->nullable()->after('taxes_amount');
            }
            if (!Schema::hasColumn('bookings', 'dob')) {
                $table->date('dob')->nullable()->after('passenger_email');
            }
            if (!Schema::hasColumn('bookings', 'gender')) {
                $table->string('gender')->nullable()->after('dob');
            }
            if (!Schema::hasColumn('bookings', 'nationality')) {
                $table->string('nationality')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('bookings', 'passport_number')) {
                $table->string('passport_number')->nullable()->after('nationality');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'is_connecting',
                'second_flight_id',
                'second_seat_number',
                'layover_airport_id',
                'layover_duration',
                'total_journey_time',
                'leg1_fare',
                'leg2_fare',
                'taxes_amount',
                'service_fee',
                'dob',
                'gender',
                'nationality',
                'passport_number',
            ]);
        });
    }
};
