<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPaymentTrackerSupply extends Model
{
    protected $table = 'b0061_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'next_delivery', 'contact_name', 'contract_until', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
