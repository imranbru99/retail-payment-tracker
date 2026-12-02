<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPaymentTrackerCrew extends Model
{
    protected $table = 'b0061_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hired_on', 'hours_week', 'overtime_ok', 'crew_note'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
