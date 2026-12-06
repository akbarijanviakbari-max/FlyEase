<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
     protected $table='auditlog';
    protected $fillable=['actor', 'action_category', 'description', 'ip_address'];
}
