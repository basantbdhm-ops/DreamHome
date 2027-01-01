<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'location', 'status', 'bhk', 'price',
        'possession', 'rera', 'image', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
