<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreRatingManagerParty extends Model
{
    protected $table = 'b0072_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'money_amount', 'renewal_on'];

    protected $casts = ['last_visit_on' => 'date', 'money_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
