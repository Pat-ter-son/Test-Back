<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Equipement extends Model
{


    protected $fillable = [
        'type',
        'brand',
        'model',
        'manufacturer',
        'diagnostic_price',
        'characteristics',
        'company_address',
        'company_city',
        'company_zipCode',
        'photo',
        'comment',
        'ip_address',
        'role',
        'serial_number', // Ajouté pour correspondre à la migration
        'mac_address', // Ajouté pour correspondre à la migration
        'company_name',




    ];
    //
}
