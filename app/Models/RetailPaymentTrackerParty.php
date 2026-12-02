<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPaymentTrackerParty extends Model
{
    protected $table = 'b0061_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'since_on', 'location_name'];

    protected $casts = ['last_visit_on' => 'date', 'since_on' => 'date'];
}
