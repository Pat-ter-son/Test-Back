<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ClientContact extends Model
{
    use HasUuids;

    protected $fillable = [
        'email',
        'phone',
        'role',
        'client_id',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
