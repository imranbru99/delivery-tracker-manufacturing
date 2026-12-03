<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryTrackerManufacturingParty extends Model
{
    protected $table = 'b0185_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'reference_code', 'channel_name', 'external_ref'];

    protected $casts = [];
}
