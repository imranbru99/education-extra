<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationExtraCash extends Model
{
    protected $table = 'b0908_cash';

    protected $fillable = ['reference_code', 'chase_on', 'currency_code', 'tax_amount', 'method_name', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'tax_amount' => 'decimal:2'];
}
