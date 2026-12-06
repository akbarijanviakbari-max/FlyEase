<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceLog extends Model
{
    protected $table='maintenance_logs';
    protected $fillable = ['aircraft_id', 'issue_description', 'assigned_tech', 'urgency', 'log_status', 'maintenance_type', 'start_date', 'end_date', 'cost', 'next_maintenance_date'];

    public function aircraft() {
        return $this->belongsTo(Aircraft::class);
    }
}
