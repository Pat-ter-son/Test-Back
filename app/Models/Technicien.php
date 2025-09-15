<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technicien extends Model
{
    protected $fillable = [
        'full_name',
        'photo',
        'specialty',
        'years_of_experience',
        'email',
        'address',
        'availability',
        'phone',
        'date_added',
    ];
}
