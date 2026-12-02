<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreRatingManagerCrew extends Model
{
    protected $table = 'b0072_crew';

    protected $fillable = ['crew_name', 'shift_name', 'active_crew', 'station_name', 'review_on', 'language_name'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date'];
}
