<?php

namespace App\Models;

use App\Models\Concerns\FormatsRupiah;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use FormatsRupiah;

    public const STATUSES = [
        'pending' => 'Pending',
        'processing' => 'Processing',
        'shipped' => 'Shipped',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'user_id',
        'order_number',
        'recipient_name',
        'recipient_email',
        'recipient_phone',
        'shipping_address',
        'city',
        'postal_code',
        'notes',
        'total_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return self::formatRupiah($this->total_amount);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getAdminBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'processing' => 'bg-info-subtle text-info border-info-subtle',
            'shipped' => 'bg-primary-subtle text-primary border-primary-subtle',
            'completed' => 'bg-success-subtle text-success border-success-subtle',
            'cancelled' => 'bg-danger-subtle text-danger border-danger-subtle',
            default => 'bg-warning-subtle text-warning border-warning-subtle',
        };
    }

    public function getLandingBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'processing' => 'badge-info',
            'shipped' => 'badge-primary',
            'completed' => 'badge-success',
            'cancelled' => 'badge-danger',
            default => 'badge-warning',
        };
    }
}
