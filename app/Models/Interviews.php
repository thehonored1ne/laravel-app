<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interviews extends Model
{
    protected  $fillable = [
        'application_id',
        'interview_date',
        'interview_time',
        'interviewer_name',
        'interview_location',
        'notes',
    ];
}
