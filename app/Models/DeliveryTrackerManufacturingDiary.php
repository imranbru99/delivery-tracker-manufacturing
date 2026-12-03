<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryTrackerManufacturingDiary extends Model
{
    protected $table = 'b0185_diary';

    protected $fillable = ['owner_name', 'location_name', 'closed_flag', 'witness_name', 'diary_note', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_on' => 'date'];
}
