<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelTrackerDiary extends Model
{
    protected $table = 'b0458_diary';

    protected $fillable = ['entry_title', 'happened_on', 'owner_name', 'closed_flag', 'cost_impact', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
