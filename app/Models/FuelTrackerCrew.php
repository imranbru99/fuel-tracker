<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelTrackerCrew extends Model
{
    protected $table = 'b0458_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'hired_on', 'review_on', 'emergency_name'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}
