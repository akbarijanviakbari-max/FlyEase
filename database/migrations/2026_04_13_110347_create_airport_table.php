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
        Schema::create('airport', function (Blueprint $table) {
           $table->id();
            $table->string('icao_code')->unique(); 
            $table->string('name');             
            $table->string('city');           
            $table->string('country');
            $table->string('region')->nullable();
            $table->string('hub_type')->default('Regional Hub');
            $table->integer('daily_flights')->default(0);
            $table->integer('terminals')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('airport');
    }
};
