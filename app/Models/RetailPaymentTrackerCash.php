<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailPaymentTrackerCash extends Model
{
    protected $table = 'b0061_cash';

    protected $fillable = ['money_title', 'issued_on', 'net_amount', 'paid_amount', 'reference_code', 'receipt_sent'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
