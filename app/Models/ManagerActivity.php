<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerActivity extends Model
{
    protected $table = 'manager_activities';

    protected $fillable = [
        'user_id',
        'action',
        'flight_id',
        'booking_id',
        'details',
        'ip_address'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function flight()
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }

    public function booking()
    {
        return $this->belongsTo(Bookings::class, 'booking_id');
    }
}
