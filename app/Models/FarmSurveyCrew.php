<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmSurveyCrew extends Model
{
    protected $table = 'b0530_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'overtime_ok', 'badge_code', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
