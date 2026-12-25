<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipment extends Model
{
    use SoftDeletes;

    protected $table = 'equipments';

    protected $fillable = [
        'customer_id',
        'type',
        'brand',
        'model',
        'serial_number',
        'patrimony_code',
        'specifications',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }

    public function getFullDescriptionAttribute(): string
    {
        $sn = $this->serial_number ? " (S/N: {$this->serial_number})" : '';
        return "{$this->type} {$this->brand} {$this->model}{$sn}";
    }
}