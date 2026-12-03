<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmSurveyRecord extends Model
{
    protected $table = 'b0530_record';

    protected $fillable = ['field_code', 'crop_name', 'field_note', 'reference_code', 'opened_on', 'balance_due'];

    protected $casts = ['opened_on' => 'date', 'balance_due' => 'decimal:2'];
}
