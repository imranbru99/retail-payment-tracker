<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPaymentTrackerDiary extends Model
{
    protected $table = 'b0061_diary';

    protected $fillable = ['entry_title', 'happened_at', 'severity', 'minutes_spent', 'public_flag', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'public_flag' => 'boolean'];
}
