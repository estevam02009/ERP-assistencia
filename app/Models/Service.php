<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'base_price',
        'estimated_minutes',
        'warranty_days',
        'is_active',
    ];

    public function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'estimated_minutes' => 'integer',
            'warranty_days' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
