<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryTrackerManufacturingSupply extends Model
{
    protected $table = 'b0185_supply';

    protected $fillable = ['item_name', 'sku_code', 'contact_name', 'min_order', 'contract_until', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
