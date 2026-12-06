<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Airport extends Model
{
     protected $table = 'airport';
    protected $fillable =['icao_code', 'name', 'city', 'country','region', 'hub_type', 'daily_flights', 'terminals', 'timezone', 'status'];

    public function flights()
    {
        return $this->hasMany(Flight::class, 'departure_airport_id', 'id');
    }
}
