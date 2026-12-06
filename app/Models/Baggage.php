<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Baggage extends Model
{
    protected $table = 'baggage';

    protected $fillable = [
        'booking_id',
        'tag_number',
        'weight',
        'number_of_bags',
        'status',
        'issues',
        'excess_fee'
    ];

    public function booking()
    {
        return $this->belongsTo(Bookings::class, 'booking_id');
    }
}
