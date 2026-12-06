<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $table='alerts';
    protected $fillable = [
        'flight_id',
        'type',
        'message',
        'is_priority'
    ];

    /**
     * Get the flight that the alert belongs to.
     */
    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }
    
}
