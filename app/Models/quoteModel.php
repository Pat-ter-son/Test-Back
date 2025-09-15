<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_name',
        'company',
        'email',
        'phone',
        'date',
        'validity',
        'status',
        'amount',
        'items',
        'notes',
        'company_name',
        'company_initials',
        'company_slogan',
        'company_address',
        'company_phone',
        'company_email',
        'company_siret',
        'company_vat'
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
        'validity' => 'integer'
    ];
}
