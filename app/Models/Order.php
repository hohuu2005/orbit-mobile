<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'user_id', 'receiver_name', 'receiver_phone', 'shipping_address', 'note',
        'payment_method', 'status', 'subtotal', 'shipping_fee', 'total', 'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'subtotal' => 'integer',
            'shipping_fee' => 'integer',
            'total' => 'integer',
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

    public function paymentLabel(): string
    {
        return $this->payment_method === 'bank' ? 'Chuyển khoản ngân hàng' : 'Thanh toán khi nhận hàng';
    }

    /** Khách chỉ được tự hủy khi đơn còn chờ xác nhận. */
    public function canBeCancelledByCustomer(): bool
    {
        return $this->status === OrderStatus::Pending;
    }
}
