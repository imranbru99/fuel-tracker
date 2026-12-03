<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuelTrackerSupply extends Model
{
    protected $table = 'b0458_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = [];
}
