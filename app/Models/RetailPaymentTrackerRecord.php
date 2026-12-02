<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPaymentTrackerRecord extends Model
{
    protected $table = 'b0061_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'floor_note', 'opened_on', 'condition_note'];

    protected $casts = ['opened_on' => 'date'];
}
