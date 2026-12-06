<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bookings extends Model
{
    protected $table ='bookings';
    protected $fillable = [
        'flight_id', 'is_connecting', 'second_flight_id', 'user_id', 'passenger_name', 'passenger_email', 
        'dob', 'gender', 'nationality', 'passport_number',
        'seat_number', 'second_seat_number', 'layover_airport_id', 'layover_duration', 'total_journey_time',
        'pnr_code', 'ticket_number', 'class', 'fare_tier', 'boarding_status', 'price_paid',
        'leg1_fare', 'leg2_fare', 'taxes_amount', 'service_fee',
        'checkin_status', 'special_assistance', 'meal_preference', 'extra_baggage', 'payment_method'
    ];

    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }

    public function secondFlight()
    {
        return $this->belongsTo(Flight::class, 'second_flight_id');
    }

    public function layoverAirport()
    {
        return $this->belongsTo(Airport::class, 'layover_airport_id');
    }

    public function baggages()
    {
        return $this->hasMany(Baggage::class, 'booking_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
