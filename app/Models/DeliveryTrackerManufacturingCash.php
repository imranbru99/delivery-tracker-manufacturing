<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryTrackerManufacturingCash extends Model
{
    protected $table = 'b0185_cash';

    protected $fillable = ['payer_name', 'issued_on', 'tax_amount', 'paid_amount', 'method_name', 'chase_on'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
