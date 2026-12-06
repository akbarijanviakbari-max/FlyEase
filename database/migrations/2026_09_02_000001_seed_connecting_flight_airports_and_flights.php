<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\Aircraft;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Seed French Airports
        $airports = [
            [
                'icao_code' => 'CDG',
                'name' => 'Paris Charles de Gaulle Airport',
                'city' => 'Paris',
                'country' => 'France',
                'region' => 'Europe',
                'hub_type' => 'International Hub',
                'daily_flights' => 450,
                'terminals' => 3,
                'timezone' => 'Europe/Paris',
                'status' => 'Active',
            ],
            [
                'icao_code' => 'ORY',
                'name' => 'Paris Orly Airport',
                'city' => 'Paris',
                'country' => 'France',
                'region' => 'Europe',
                'hub_type' => 'Regional Hub',
                'daily_flights' => 220,
                'terminals' => 4,
                'timezone' => 'Europe/Paris',
                'status' => 'Active',
            ],
            [
                'icao_code' => 'NCE',
                'name' => "Nice Côte d'Azur Airport",
                'city' => 'Nice',
                'country' => 'France',
                'region' => 'Europe',
                'hub_type' => 'Regional Hub',
                'daily_flights' => 150,
                'terminals' => 2,
                'timezone' => 'Europe/Paris',
                'status' => 'Active',
            ],
            [
                'icao_code' => 'LYS',
                'name' => 'Lyon-Saint Exupéry Airport',
                'city' => 'Lyon',
                'country' => 'France',
                'region' => 'Europe',
                'hub_type' => 'Regional Hub',
                'daily_flights' => 120,
                'terminals' => 2,
                'timezone' => 'Europe/Paris',
                'status' => 'Active',
            ],
        ];

        foreach ($airports as $ap) {
            Airport::updateOrCreate(['icao_code' => $ap['icao_code']], $ap);
        }

        // 2. Ensure AMD & BOM exist properly
        $amd = Airport::where('icao_code', 'AMD')->first();
        if (!$amd) {
            $amd = Airport::create([
                'icao_code' => 'AMD',
                'name' => 'Sardar Vallabhbhai Patel International Airport',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'region' => 'Asia',
                'hub_type' => 'International Hub',
                'daily_flights' => 180,
                'terminals' => 2,
                'timezone' => 'Asia/Kolkata',
                'status' => 'Active',
            ]);
        } else {
            // Fix spelling if needed
            $amd->update(['city' => 'Ahmedabad', 'country' => 'India']);
        }

        $bom = Airport::where('icao_code', 'BOM')->first();
        if (!$bom) {
            $bom = Airport::create([
                'icao_code' => 'BOM',
                'name' => 'Chhatrapati Shivaji Maharaj International Airport',
                'city' => 'Mumbai',
                'country' => 'India',
                'region' => 'Asia',
                'hub_type' => 'International Hub',
                'daily_flights' => 600,
                'terminals' => 2,
                'timezone' => 'Asia/Kolkata',
                'status' => 'Active',
            ]);
        }

        $cdg = Airport::where('icao_code', 'CDG')->first();
        $aircraft1 = Aircraft::first() ? Aircraft::first()->id : 1;
        $aircraft2 = Aircraft::skip(1)->first() ? Aircraft::skip(1)->first()->id : 1;

        // 3. Seed test connecting flight legs
        $depDate = Carbon::now()->addDays(2);

        // Leg 1: FE-101 Ahmedabad (AMD) -> Mumbai (BOM)
        Flight::updateOrCreate(
            ['flight_number' => 'FE-101'],
            [
                'aircraft_id' => $aircraft1,
                'departure_airport_id' => $amd->id,
                'arrival_airport_id' => $bom->id,
                'departure_time' => $depDate->copy()->setTime(10, 0, 0),
                'arrival_time' => $depDate->copy()->setTime(11, 30, 0),
                'price' => 2500.00,
                'gate' => 'G03',
                'terminal' => 'T1',
                'status' => 'Scheduled',
                'flight_boarding_status' => 'Scheduled',
            ]
        );

        // Leg 2: FE-205 Mumbai (BOM) -> Paris Charles de Gaulle (CDG)
        Flight::updateOrCreate(
            ['flight_number' => 'FE-205'],
            [
                'aircraft_id' => $aircraft2,
                'departure_airport_id' => $bom->id,
                'arrival_airport_id' => $cdg->id,
                'departure_time' => $depDate->copy()->setTime(14, 0, 0),
                'arrival_time' => $depDate->copy()->setTime(19, 30, 0),
                'price' => 35000.00,
                'gate' => 'G12',
                'terminal' => 'T2',
                'status' => 'Scheduled',
                'flight_boarding_status' => 'Scheduled',
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Flight::whereIn('flight_number', ['FE-101', 'FE-205'])->delete();
        Airport::whereIn('icao_code', ['CDG', 'ORY', 'NCE', 'LYS'])->delete();
    }
};
