<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmSurveyParty extends Model
{
    protected $table = 'b0530_party';

    protected $fillable = ['account_name', 'contact_name', 'account_note', 'reference_code', 'approved_flag', 'source_name'];

    protected $casts = ['approved_flag' => 'boolean'];
}
