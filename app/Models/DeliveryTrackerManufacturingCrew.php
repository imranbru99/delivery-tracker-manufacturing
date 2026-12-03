<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryTrackerManufacturingCrew extends Model
{
    protected $table = 'b0185_crew';

    protected $fillable = ['role_title', 'shift_name', 'hours_week', 'active_crew', 'review_on', 'overtime_ok'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
