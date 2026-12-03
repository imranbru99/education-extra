<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationExtraSupply extends Model
{
    protected $table = 'b0908_supply';

    protected $fillable = ['contact_name', 'min_order', 'quality_ok', 'warehouse_name', 'tax_number', 'preferred'];

    protected $casts = ['quality_ok' => 'boolean', 'preferred' => 'boolean'];
}
