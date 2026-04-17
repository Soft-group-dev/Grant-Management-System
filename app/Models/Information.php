<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Information extends Model
{
    protected $table = 'information';

    protected $fillable = [
        'application_start_date',
        'application_end_date',
        'allocated_amount',
        'grant_winners_count',
        'faculty_information',
    ];
}
