<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractModel extends Model
{
    protected $table = 'contrat_maintenance';

    protected $fillable = [
        'client_id',
        'user_id',
        'reference_number',
        'title',
        'formula',
        'contract_type',
        'status',
        'start_date',
        'end_date',
        'amount',
        'frequency',
        'contact',
        'origin',
        'equipment_details',
        'preamble',
        'provider_commitments',
        'client_commitments',
        'notes',
    ];

    protected $dates = [
        'start_date',
        'end_date',
        'created_at',
        'updated_at'
    ];
}
