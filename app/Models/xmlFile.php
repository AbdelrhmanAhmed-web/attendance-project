<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class xmlFile extends Model
{
    protected $fillable = [
        'pin',
        's_time',
        'machine_name',
        'check_type',
        'sensor_id',
        's_date',
    ];
}
