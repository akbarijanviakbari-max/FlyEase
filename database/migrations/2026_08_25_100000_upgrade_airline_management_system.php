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
        // 1. Add fields to 'users' table
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('Active')->after('user_type');
            }
            if (!Schema::hasColumn('users', 'permissions')) {
                $table->text('permissions')->nullable()->after('status');
            }
        });

        // 2. Add fields to 'airport' table
        Schema::table('airport', function (Blueprint $table) {
            if (!Schema::hasColumn('airport', 'timezone')) {
                $table->string('timezone')->default('UTC')->after('terminals');
            }
            if (!Schema::hasColumn('airport', 'status')) {
                $table->string('status')->default('Active')->after('timezone');
            }
        });

        // 3. Add fields to 'aircraft' table
        Schema::table('aircraft', function (Blueprint $table) {
            if (!Schema::hasColumn('aircraft', 'economy_seats')) {
                $table->integer('economy_seats')->default(150)->after('capacity');
            }
            if (!Schema::hasColumn('aircraft', 'business_seats')) {
                $table->integer('business_seats')->default(20)->after('economy_seats');
            }
            if (!Schema::hasColumn('aircraft', 'first_seats')) {
                $table->integer('first_seats')->default(12)->after('business_seats');
            }
        });

        // 4. Add fields to 'maintenance_logs' table
        Schema::table('maintenance_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('maintenance_logs', 'maintenance_type')) {
                $table->string('maintenance_type')->default('Routine')->after('urgency');
            }
            if (!Schema::hasColumn('maintenance_logs', 'start_date')) {
                $table->dateTime('start_date')->nullable()->after('maintenance_type');
            }
            if (!Schema::hasColumn('maintenance_logs', 'end_date')) {
                $table->dateTime('end_date')->nullable()->after('start_date');
            }
            if (!Schema::hasColumn('maintenance_logs', 'cost')) {
                $table->decimal('cost', 10, 2)->nullable()->after('end_date');
            }
            if (!Schema::hasColumn('maintenance_logs', 'next_maintenance_date')) {
                $table->date('next_maintenance_date')->nullable()->after('cost');
            }
        });

        // 5. Create 'payment_transactions' table
        if (!Schema::hasTable('payment_transactions')) {
            Schema::create('payment_transactions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('booking_id')->nullable();
                $table->string('transaction_id')->unique();
                $table->decimal('amount', 10, 2);
                $table->dateTime('payment_date');
                $table->string('payment_method')->default('Wallet');
                $table->string('payment_status')->default('Paid');
                $table->string('refund_status')->default('None');
                $table->timestamps();
            });
        }

        // 6. Create 'notifications' table
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->id();
                $table->string('type'); // Booking, Payment, Cancellation, Delay, Maintenance
                $table->string('title');
                $table->text('message');
                $table->boolean('is_read')->default(false);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('payment_transactions');

        Schema::table('maintenance_logs', function (Blueprint $table) {
            $table->dropColumn(['maintenance_type', 'start_date', 'end_date', 'cost', 'next_maintenance_date']);
        });

        Schema::table('aircraft', function (Blueprint $table) {
            $table->dropColumn(['economy_seats', 'business_seats', 'first_seats']);
        });

        Schema::table('airport', function (Blueprint $table) {
            $table->dropColumn(['timezone', 'status']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status', 'permissions']);
        });
    }
};
