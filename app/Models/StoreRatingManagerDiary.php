<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreRatingManagerDiary extends Model
{
    protected $table = 'b0072_diary';

    protected $fillable = ['entry_title', 'owner_name', 'location_name', 'attachment_ref', 'minutes_spent', 'public_flag'];

    protected $casts = ['public_flag' => 'boolean'];
}
