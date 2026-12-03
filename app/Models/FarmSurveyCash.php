<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmSurveyCash extends Model
{
    protected $table = 'b0530_cash';

    protected $fillable = ['money_title', 'issued_on', 'net_amount', 'tax_amount', 'reference_code', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
