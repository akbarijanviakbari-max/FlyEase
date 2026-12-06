<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaggagePolicy extends Model
{
    protected $table = 'baggage_policies';
    protected $fillable = ['class_name','cabin_weight','checkin_weight','excess_fee_per_kg'];
}
