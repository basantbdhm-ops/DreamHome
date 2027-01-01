<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsletterSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'marketing_consent_at',
        'subscribed_at',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'marketing_consent_at' => 'datetime',
            'subscribed_at' => 'datetime',
        ];
    }
}
