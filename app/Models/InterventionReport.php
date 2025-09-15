<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterventionReport extends Model
{
    use HasFactory;

    protected $table = "intervention";

    protected $fillable = [
        'equipment_id',
        'client_id',
        'technician_id',
        'user_id',
        'problem_description',
        'report_date',
        'status',
        'contact_time',
        'repair_start_date',
        'repair_end_date',
        'repair_duration',
        'technician_findings',
        'is_tested_certified',
        'is_sent_for_maintenance',
        'needs_delivery',
        'delivery_price',
        'under_contract',
        'audio_file_path',
        'pdf_report_path',
        'signature_metadata',
        'technician_signature_path',
        'customer_signature_path',
        'signature_ip',
        'signed_at',
    ];

    protected $casts = [
        'is_tested_certified' => 'boolean',
        'is_sent_for_maintenance' => 'boolean',
        'needs_delivery' => 'boolean',
        'under_contract' => 'boolean',
        'signature_metadata' => 'array',
        'report_date' => 'datetime',
        'repair_start_date' => 'datetime',
        'repair_end_date' => 'datetime',
        'contact_time' => 'datetime:H:i',
        'signed_at' => 'datetime',
    ];

    // Relations
    public function equipment()
    {
        return $this->belongsTo(Equipement::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function technician()
    {
        return $this->belongsTo(Technicien::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
