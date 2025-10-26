<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contacts extends Model
{
    protected  $fillable = [
        'application_id',
        'contact_name',
        'contact_email',
        'contact_phone',
        'relationship',
        'notes',
    ];
}
