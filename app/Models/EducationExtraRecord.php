<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationExtraRecord extends Model
{
    protected $table = 'b0908_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'priority_band', 'location_name', 'window_end'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'window_end' => 'datetime'];
}
