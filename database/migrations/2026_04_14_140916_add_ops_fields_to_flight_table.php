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
        Schema::table('flight', function (Blueprint $table) {
            if (!Schema::hasColumn('flight', 'gate')) {
            $table->string('gate')->nullable()->after('price');
        }
        if (!Schema::hasColumn('flight', 'status')) {
            $table->string('status')->default('On Time')->after('gate');
        }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flight', function (Blueprint $table) {
            //
        });
    }
};
