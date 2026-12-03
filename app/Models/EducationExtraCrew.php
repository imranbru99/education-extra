<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationExtraCrew extends Model
{
    protected $table = 'b0908_crew';

    protected $fillable = ['station_name', 'skill_name', 'overtime_ok', 'crew_note', 'hours_week', 'active_crew'];

    protected $casts = ['overtime_ok' => 'boolean', 'active_crew' => 'boolean'];
}
