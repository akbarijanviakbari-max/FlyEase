<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Airport;
use App\Models\Aircraft;
use App\Models\Flight;
use App\Models\Bookings;
use App\Models\Coupon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with demo data for college presentation.
     */
    public function run(): void
    {
        // 1. Seed Core Users
        $admin = User::updateOrCreate(
            ['email' => 'admin123@gmail.com'],
            [
                'name' => 'Admin Controller',
                'password' => Hash::make('Admin'),
                'user_type' => 3, // Admin
                'status' => 'Active',
            ]
        );

        $manager = User::updateOrCreate(
            ['email' => 'janvi@gmail.com'],
            [
                'name' => 'Janvi Manager',
                'password' => Hash::make('Admin'),
                'user_type' => 2, // Manager
                'status' => 'Active',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'jaimi@gmail.com'],
            [
                'name' => 'Jaimi Customer',
                'password' => Hash::make('Admin'),
                'user_type' => 1, // Customer
                'status' => 'Active',
            ]
        );

        $demoUser = User::updateOrCreate(
            ['email' => 'priya@example.com'],
            [
                'name' => 'Priya Sharma',
                'password' => Hash::make('password'),
                'user_type' => 1,
                'status' => 'Active',
            ]
        );

        // 2. Seed Realistic Indian Airports
        $airportsData = [
            [
                'icao_code' => 'BOM',
                'name' => 'Chhatrapati Shivaji Maharaj International Airport',
                'city' => 'Mumbai',
                'country' => 'India',
                'region' => 'Asia',
                'hub_type' => 'International Hub',
                'daily_flights' => 850,
                'terminals' => 2,
                'timezone' => 'Asia/Kolkata',
                'status' => 'Active',
            ],
            [
                'icao_code' => 'DEL',
                'name' => 'Indira Gandhi International Airport',
                'city' => 'Delhi',
                'country' => 'India',
                'region' => 'Asia',
                'hub_type' => 'International Hub',
                'daily_flights' => 1200,
                'terminals' => 3,
                'timezone' => 'Asia/Kolkata',
                'status' => 'Active',
            ],
            [
                'icao_code' => 'BLR',
                'name' => 'Kempegowda International Airport',
                'city' => 'Bengaluru',
                'country' => 'India',
                'region' => 'Asia',
                'hub_type' => 'International Hub',
                'daily_flights' => 650,
                'terminals' => 2,
                'timezone' => 'Asia/Kolkata',
                'status' => 'Active',
            ],
            [
                'icao_code' => 'GOI',
                'name' => 'Manohar International Airport (Dabolim/Mopa)',
                'city' => 'Goa',
                'country' => 'India',
                'region' => 'Asia',
                'hub_type' => 'Regional Hub',
                'daily_flights' => 180,
                'terminals' => 2,
                'timezone' => 'Asia/Kolkata',
                'status' => 'Active',
            ],
            [
                'icao_code' => 'HYD',
                'name' => 'Rajiv Gandhi International Airport',
                'city' => 'Hyderabad',
                'country' => 'India',
                'region' => 'Asia',
                'hub_type' => 'International Hub',
                'daily_flights' => 450,
                'terminals' => 2,
                'timezone' => 'Asia/Kolkata',
                'status' => 'Active',
            ],
            [
                'icao_code' => 'MAA',
                'name' => 'Chennai International Airport',
                'city' => 'Chennai',
                'country' => 'India',
                'region' => 'Asia',
                'hub_type' => 'International Hub',
                'daily_flights' => 400,
                'terminals' => 4,
                'timezone' => 'Asia/Kolkata',
                'status' => 'Active',
            ],
            [
                'icao_code' => 'CCU',
                'name' => 'Netaji Subhash Chandra Bose International Airport',
                'city' => 'Kolkata',
                'country' => 'India',
                'region' => 'Asia',
                'hub_type' => 'International Hub',
                'daily_flights' => 380,
                'terminals' => 2,
                'timezone' => 'Asia/Kolkata',
                'status' => 'Active',
            ],
            [
                'icao_code' => 'AMD',
                'name' => 'Sardar Vallabhbhai Patel International Airport',
                'city' => 'Ahmedabad',
                'country' => 'India',
                'region' => 'Asia',
                'hub_type' => 'International Hub',
                'daily_flights' => 260,
                'terminals' => 2,
                'timezone' => 'Asia/Kolkata',
                'status' => 'Active',
            ],
            [
                'icao_code' => 'JAI',
                'name' => 'Jaipur International Airport',
                'city' => 'Jaipur',
                'country' => 'India',
                'region' => 'Asia',
                'hub_type' => 'Regional Hub',
                'daily_flights' => 140,
                'terminals' => 2,
                'timezone' => 'Asia/Kolkata',
                'status' => 'Active',
            ],
            [
                'icao_code' => 'PNQ',
                'name' => 'Pune International Airport',
                'city' => 'Pune',
                'country' => 'India',
                'region' => 'Asia',
                'hub_type' => 'Regional Hub',
                'daily_flights' => 190,
                'terminals' => 2,
                'timezone' => 'Asia/Kolkata',
                'status' => 'Active',
            ],
        ];

        $airports = [];
        foreach ($airportsData as $ap) {
            $airports[$ap['icao_code']] = Airport::updateOrCreate(['icao_code' => $ap['icao_code']], $ap);
        }

        // 3. Seed Fleet / Aircraft
        $aircraftList = [
            [
                'tail_id' => 'VT-FEA',
                'airline_name' => 'FlyEase Premium',
                'model' => 'Airbus A320neo',
                'capacity' => 180,
                'status' => 'ACTIVE',
            ],
            [
                'tail_id' => 'VT-FEB',
                'airline_name' => 'FlyEase Express',
                'model' => 'Boeing 737 Max 8',
                'capacity' => 189,
                'status' => 'ACTIVE',
            ],
            [
                'tail_id' => 'VT-FEC',
                'airline_name' => 'FlyEase Prime',
                'model' => 'Airbus A321LR',
                'capacity' => 220,
                'status' => 'ACTIVE',
            ],
            [
                'tail_id' => 'VT-FED',
                'airline_name' => 'FlyEase Global',
                'model' => 'Boeing 787-9 Dreamliner',
                'capacity' => 296,
                'status' => 'ACTIVE',
            ],
        ];

        $aircrafts = [];
        foreach ($aircraftList as $ac) {
            $aircrafts[] = Aircraft::updateOrCreate(
                ['tail_id' => $ac['tail_id']],
                $ac
            );
        }

        // 4. Seed 10-12 Realistic Indian Flight Routes (with future dates)
        $now = Carbon::now();
        $tomorrow = $now->copy()->addDay();
        $day2 = $now->copy()->addDays(2);
        $day3 = $now->copy()->addDays(3);
        $day4 = $now->copy()->addDays(4);

        $flightsData = [
            // BOM -> DEL
            [
                'flight_number' => 'FE-101',
                'aircraft_id' => $aircrafts[0]->id,
                'departure_airport_id' => $airports['BOM']->id,
                'arrival_airport_id' => $airports['DEL']->id,
                'departure_time' => $tomorrow->copy()->setTime(8, 30, 0),
                'arrival_time' => $tomorrow->copy()->setTime(10, 45, 0),
                'price' => 3499.00,
                'gate' => 'G-04',
                'terminal' => 'T2',
                'status' => 'Scheduled',
                'flight_boarding_status' => 'Scheduled',
                'delay_status' => 'On Time',
            ],
            // DEL -> BLR
            [
                'flight_number' => 'FE-204',
                'aircraft_id' => $aircrafts[1]->id,
                'departure_airport_id' => $airports['DEL']->id,
                'arrival_airport_id' => $airports['BLR']->id,
                'departure_time' => $tomorrow->copy()->setTime(11, 15, 0),
                'arrival_time' => $tomorrow->copy()->setTime(14, 0, 0),
                'price' => 4199.00,
                'gate' => 'G-12',
                'terminal' => 'T3',
                'status' => 'Scheduled',
                'flight_boarding_status' => 'Scheduled',
                'delay_status' => 'On Time',
            ],
            // BLR -> GOI
            [
                'flight_number' => 'FE-305',
                'aircraft_id' => $aircrafts[0]->id,
                'departure_airport_id' => $airports['BLR']->id,
                'arrival_airport_id' => $airports['GOI']->id,
                'departure_time' => $tomorrow->copy()->setTime(14, 30, 0),
                'arrival_time' => $tomorrow->copy()->setTime(15, 45, 0),
                'price' => 2499.00,
                'gate' => 'G-06',
                'terminal' => 'T1',
                'status' => 'Scheduled',
                'flight_boarding_status' => 'Scheduled',
                'delay_status' => 'On Time',
            ],
            // HYD -> MAA
            [
                'flight_number' => 'FE-402',
                'aircraft_id' => $aircrafts[2]->id,
                'departure_airport_id' => $airports['HYD']->id,
                'arrival_airport_id' => $airports['MAA']->id,
                'departure_time' => $tomorrow->copy()->setTime(9, 0, 0),
                'arrival_time' => $tomorrow->copy()->setTime(10, 15, 0),
                'price' => 2199.00,
                'gate' => 'G-08',
                'terminal' => 'T1',
                'status' => 'Scheduled',
                'flight_boarding_status' => 'Scheduled',
                'delay_status' => 'On Time',
            ],
            // CCU -> DEL
            [
                'flight_number' => 'FE-501',
                'aircraft_id' => $aircrafts[1]->id,
                'departure_airport_id' => $airports['CCU']->id,
                'arrival_airport_id' => $airports['DEL']->id,
                'departure_time' => $tomorrow->copy()->setTime(16, 0, 0),
                'arrival_time' => $tomorrow->copy()->setTime(18, 20, 0),
                'price' => 3899.00,
                'gate' => 'G-02',
                'terminal' => 'T2',
                'status' => 'Scheduled',
                'flight_boarding_status' => 'Scheduled',
                'delay_status' => 'On Time',
            ],
            // AMD -> BOM
            [
                'flight_number' => 'FE-603',
                'aircraft_id' => $aircrafts[0]->id,
                'departure_airport_id' => $airports['AMD']->id,
                'arrival_airport_id' => $airports['BOM']->id,
                'departure_time' => $tomorrow->copy()->setTime(7, 45, 0),
                'arrival_time' => $tomorrow->copy()->setTime(9, 0, 0),
                'price' => 2299.00,
                'gate' => 'G-03',
                'terminal' => 'T1',
                'status' => 'Scheduled',
                'flight_boarding_status' => 'Scheduled',
                'delay_status' => 'On Time',
            ],
            // BOM -> GOI
            [
                'flight_number' => 'FE-708',
                'aircraft_id' => $aircrafts[2]->id,
                'departure_airport_id' => $airports['BOM']->id,
                'arrival_airport_id' => $airports['GOI']->id,
                'departure_time' => $day2->copy()->setTime(12, 0, 0),
                'arrival_time' => $day2->copy()->setTime(13, 15, 0),
                'price' => 2799.00,
                'gate' => 'G-10',
                'terminal' => 'T2',
                'status' => 'Scheduled',
                'flight_boarding_status' => 'Scheduled',
                'delay_status' => 'On Time',
            ],
            // DEL -> HYD
            [
                'flight_number' => 'FE-812',
                'aircraft_id' => $aircrafts[3]->id,
                'departure_airport_id' => $airports['DEL']->id,
                'arrival_airport_id' => $airports['HYD']->id,
                'departure_time' => $day2->copy()->setTime(15, 30, 0),
                'arrival_time' => $day2->copy()->setTime(17, 45, 0),
                'price' => 3999.00,
                'gate' => 'G-15',
                'terminal' => 'T3',
                'status' => 'Scheduled',
                'flight_boarding_status' => 'Scheduled',
                'delay_status' => 'On Time',
            ],
            // MAA -> BLR
            [
                'flight_number' => 'FE-915',
                'aircraft_id' => $aircrafts[0]->id,
                'departure_airport_id' => $airports['MAA']->id,
                'arrival_airport_id' => $airports['BLR']->id,
                'departure_time' => $day3->copy()->setTime(6, 30, 0),
                'arrival_time' => $day3->copy()->setTime(7, 30, 0),
                'price' => 1899.00,
                'gate' => 'G-05',
                'terminal' => 'T1',
                'status' => 'Scheduled',
                'flight_boarding_status' => 'Scheduled',
                'delay_status' => 'On Time',
            ],
            // DEL -> BOM
            [
                'flight_number' => 'FE-102',
                'aircraft_id' => $aircrafts[3]->id,
                'departure_airport_id' => $airports['DEL']->id,
                'arrival_airport_id' => $airports['BOM']->id,
                'departure_time' => $day3->copy()->setTime(19, 0, 0),
                'arrival_time' => $day3->copy()->setTime(21, 15, 0),
                'price' => 3599.00,
                'gate' => 'G-14',
                'terminal' => 'T3',
                'status' => 'Scheduled',
                'flight_boarding_status' => 'Scheduled',
                'delay_status' => 'On Time',
            ],
            // JAI -> BOM
            [
                'flight_number' => 'FE-411',
                'aircraft_id' => $aircrafts[1]->id,
                'departure_airport_id' => $airports['JAI']->id,
                'arrival_airport_id' => $airports['BOM']->id,
                'departure_time' => $day4->copy()->setTime(10, 0, 0),
                'arrival_time' => $day4->copy()->setTime(11, 50, 0),
                'price' => 2899.00,
                'gate' => 'G-01',
                'terminal' => 'T1',
                'status' => 'Scheduled',
                'flight_boarding_status' => 'Scheduled',
                'delay_status' => 'On Time',
            ],
        ];

        $seededFlights = [];
        foreach ($flightsData as $fData) {
            $seededFlights[$fData['flight_number']] = Flight::updateOrCreate(
                ['flight_number' => $fData['flight_number']],
                $fData
            );
        }

        // 5. Seed Test Bookings with Working PNRs for Lookup & Demo
        $sampleBookings = [
            [
                'pnr_code' => 'FLY-A1B2C3',
                'ticket_number' => 'TK-FE101-0988',
                'flight_id' => $seededFlights['FE-101']->id,
                'user_id' => $demoUser->id,
                'passenger_name' => 'Priya Sharma',
                'passenger_email' => 'priya@example.com',
                'dob' => '1995-04-12',
                'gender' => 'Female',
                'nationality' => 'Indian',
                'passport_number' => 'N9876543',
                'seat_number' => '12A',
                'class' => 'Economy',
                'boarding_status' => 'Confirmed',
                'checkin_status' => 'Awaiting',
                'price_paid' => 3499.00,
            ],
            [
                'pnr_code' => 'FLY-DEMO99',
                'ticket_number' => 'TK-FE204-5541',
                'flight_id' => $seededFlights['FE-204']->id,
                'user_id' => $customer->id,
                'passenger_name' => 'Rahul Verma',
                'passenger_email' => 'rahul@example.com',
                'dob' => '1992-08-25',
                'gender' => 'Male',
                'nationality' => 'Indian',
                'passport_number' => 'Z1234567',
                'seat_number' => '14C',
                'class' => 'Business',
                'boarding_status' => 'Confirmed',
                'checkin_status' => 'Checked In',
                'price_paid' => 6499.00,
            ],
            [
                'pnr_code' => 'FLY-VIP777',
                'ticket_number' => 'TK-FE305-7788',
                'flight_id' => $seededFlights['FE-305']->id,
                'user_id' => $customer->id,
                'passenger_name' => 'Ananya Iyer',
                'passenger_email' => 'ananya@example.com',
                'dob' => '1998-11-03',
                'gender' => 'Female',
                'nationality' => 'Indian',
                'passport_number' => 'K4567890',
                'seat_number' => '2B',
                'class' => 'First Class',
                'boarding_status' => 'Confirmed',
                'checkin_status' => 'Awaiting',
                'price_paid' => 4999.00,
            ],
        ];

        foreach ($sampleBookings as $bData) {
            Bookings::updateOrCreate(['pnr_code' => $bData['pnr_code']], $bData);
        }

        // 6. Seed Active Promotional Coupons / Offers
        $coupons = [
            [
                'code' => 'FLYEASE500',
                'discount_percentage' => 15,
                'expiry_date' => Carbon::now()->addMonths(6),
                'usage_limit' => 500,
                'used_count' => 14,
                'is_active' => true,
            ],
            [
                'code' => 'STUDENT15',
                'discount_percentage' => 15,
                'expiry_date' => Carbon::now()->addMonths(6),
                'usage_limit' => 300,
                'used_count' => 28,
                'is_active' => true,
            ],
            [
                'code' => 'DEFENCE20',
                'discount_percentage' => 20,
                'expiry_date' => Carbon::now()->addMonths(6),
                'usage_limit' => 200,
                'used_count' => 9,
                'is_active' => true,
            ],
            [
                'code' => 'SENIOR10',
                'discount_percentage' => 10,
                'expiry_date' => Carbon::now()->addMonths(6),
                'usage_limit' => 400,
                'used_count' => 16,
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $c) {
            Coupon::updateOrCreate(['code' => $c['code']], $c);
        }
    }
}
