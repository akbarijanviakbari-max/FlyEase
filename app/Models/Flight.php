<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flight extends Model
{
     protected $table='flight';
    protected $fillable = ['flight_number', 'aircraft_id', 'departure_airport_id', 'arrival_airport_id', 'departure_time', 'arrival_time', 'price', 'gate', 'terminal', 'status', 'delay_status', 'flight_boarding_status', 'operational_notes'];

    public function aircraft() {
        return $this->belongsTo(Aircraft::class, 'aircraft_id');
    }

    // Connect to Departure Airport
   public function departureAirport()
    {
        return $this->belongsTo(Airport::class, 'departure_airport_id','id');
    }

    // 2. Link the Arrival ID to the Airport Model
    public function arrivalAirport()
    {
        return $this->belongsTo(Airport::class, 'arrival_airport_id','id');
    }

    public function bookings()
    {
        return $this->hasMany(Bookings::class, 'flight_id','id');
    }

    public function alerts()
    {
        return $this->hasMany(Alert::class);
    }

    public static function getOccupiedSeats($flightId, $excludeBookingId = null)
    {
        $leg1Seats = Bookings::where('flight_id', $flightId)
            ->where('boarding_status', '!=', 'Cancelled')
            ->when($excludeBookingId, function($q) use ($excludeBookingId) {
                $q->where('id', '!=', $excludeBookingId);
            })
            ->pluck('seat_number')
            ->filter()
            ->toArray();

        $leg2Seats = Bookings::where('second_flight_id', $flightId)
            ->where('boarding_status', '!=', 'Cancelled')
            ->when($excludeBookingId, function($q) use ($excludeBookingId) {
                $q->where('id', '!=', $excludeBookingId);
            })
            ->pluck('second_seat_number')
            ->filter()
            ->toArray();

        return array_values(array_unique(array_merge($leg1Seats, $leg2Seats)));
    }

    public function getAvailableSeatsAttribute()
    {
        $capacity = $this->aircraft->capacity ?? 180;
        $occupiedCount = count(self::getOccupiedSeats($this->id));
        return max(0, $capacity - $occupiedCount);
    }
}
