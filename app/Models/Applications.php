<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Applications extends Model
{
    use HasFactory;

    protected  $fillable = [
        'company_name',
        'position',
        'application_date',
        'status',
        'notes',
    ];
}
