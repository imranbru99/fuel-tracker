<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelTrackerCash extends Model
{
    protected $table = 'b0458_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'due_on', 'paid_amount', 'reference_code'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'paid_amount' => 'decimal:2'];
}
