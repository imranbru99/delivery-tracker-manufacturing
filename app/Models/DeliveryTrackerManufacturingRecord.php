<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryTrackerManufacturingRecord extends Model
{
    protected $table = 'b0185_record';

    protected $fillable = ['stop_name', 'route_code', 'window_start', 'qty_good', 'quantity_count', 'approved_flag'];

    protected $casts = ['window_start' => 'datetime', 'approved_flag' => 'boolean'];
}
