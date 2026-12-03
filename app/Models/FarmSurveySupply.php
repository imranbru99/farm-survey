<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmSurveySupply extends Model
{
    protected $table = 'b0530_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'next_delivery', 'preferred', 'contact_name', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean'];
}
