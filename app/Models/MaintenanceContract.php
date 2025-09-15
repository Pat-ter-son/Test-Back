<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class MaintenanceContract extends Model
{
    use HasUuids;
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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
