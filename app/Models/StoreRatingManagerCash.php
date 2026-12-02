<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreRatingManagerCash extends Model
{
    protected $table = 'b0072_cash';

    protected $fillable = ['money_title', 'issued_on', 'tax_amount', 'money_state', 'late_fee', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
