<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationExtraParty extends Model
{
    protected $table = 'b0908_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'credit_ok', 'channel_name', 'renewal_on'];

    protected $casts = ['credit_ok' => 'boolean', 'renewal_on' => 'date'];
}
