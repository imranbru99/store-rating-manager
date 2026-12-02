<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreRatingManagerRecord extends Model
{
    protected $table = 'b0072_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'reference_code', 'due_on', 'condition_note'];

    protected $casts = ['due_on' => 'date'];
}
