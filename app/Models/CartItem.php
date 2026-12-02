<?php

namespace App\Models;

use App\Models\Concerns\FormatsRupiah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    use FormatsRupiah;

    protected $fillable = [
        'user_id',
        'product_id',
        'size',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getSubtotalAttribute(): float
    {
        return (float) ($this->product?->regular_price ?? 0) * $this->quantity;
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return self::formatRupiah($this->subtotal);
    }
}
