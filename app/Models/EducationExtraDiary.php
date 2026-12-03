<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationExtraDiary extends Model
{
    protected $table = 'b0908_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'owner_name', 'minutes_spent', 'next_step'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime'];
}
