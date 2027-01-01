<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteVisitLead extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'mobile',
        'email',
        'project',
        'configuration',
        'visit_date',
        'visit_time',
        'message',
        'marketing_consent',
        'source',
        'consent_at',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'marketing_consent' => 'boolean',
            'consent_at' => 'datetime',
        ];
    }
}
