<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreRatingManagerSupply extends Model
{
    protected $table = 'b0072_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'last_cost', 'lead_days', 'preferred', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
