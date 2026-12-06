<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aircraft extends Model
{
    protected $table = 'aircraft';
    protected $fillable =['tail_id','airline_name','model','capacity','status','economy_seats','business_seats','first_seats'];

    public function maintenanceLogs() {
    return $this->hasMany(MaintenanceLog::class);
    }
}
