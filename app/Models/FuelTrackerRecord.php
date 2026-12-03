<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelTrackerRecord extends Model
{
    protected $table = 'b0458_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'run_note', 'money_amount', 'sequence_no'];

    protected $casts = ['delivered' => 'boolean', 'money_amount' => 'decimal:2'];
}
