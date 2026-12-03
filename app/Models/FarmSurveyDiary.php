<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmSurveyDiary extends Model
{
    protected $table = 'b0530_diary';

    protected $fillable = ['entry_title', 'happened_at', 'entry_body', 'minutes_spent', 'public_flag', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'public_flag' => 'boolean'];
}
