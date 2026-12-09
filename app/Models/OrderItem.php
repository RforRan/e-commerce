<?php

namespace App\Models;

use App\Models\Concerns\FormatsRupiah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use FormatsRupiah;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'size',
        'unit_price',
        'quantity',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'quantity' => 'integer',
            'subtotal' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getFormattedUnitPriceAttribute(): string
    {
        return self::formatRupiah($this->unit_price);
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return self::formatRupiah($this->subtotal);
    }
}
