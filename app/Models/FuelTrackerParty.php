<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelTrackerParty extends Model
{
    protected $table = 'b0458_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'reference_code', 'channel_name', 'external_ref'];

    protected $casts = ['credit_ok' => 'boolean'];
}
