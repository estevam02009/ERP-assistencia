<?php

namespace App\Models;

use App\Enums\ServiceOrderItemType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceOrderItem extends Model
{
    protected $fillable = [
        'service_order_id',
        'item_type',
        'product_id',
        'service_id',
        'description',
        'quantity',
        'unit_price',
        'subtotal',
        'stock_deducted',
    ];

    protected function casts(): array
    {
        return [
            'item_type' => ServiceOrderItemType::class,
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'stock_deducted' => 'boolean',
        ];
    }

    public function serviceOrder(): BelongsTo
    {
        return $this->belongsTo(ServiceOrder::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}