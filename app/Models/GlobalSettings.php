<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GlobalSettings extends Model
{
    protected $table = 'globalsettings';
    protected $fillable = ['setting_key', 'setting_value'];
}
