<?php

declare(strict_types=1);

namespace App\Models\WholesalerRouting;

use App\Models\ProductOrder;
use App\Models\Reseller;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoutedOrder extends Model
{
    use HasUuids;

    public const STATUS_PENDING = 'PENDING';
    public const STATUS_ROUTING = 'ROUTING';
    public const STATUS_REVIEW_REQUIRED = 'REVIEW_REQUIRED';
    public const STATUS_PLACED = 'PLACED';
    public const STATUS_PARTIALLY_PLACED = 'PARTIALLY_PLACED';
    public const STATUS_DISPATCHED = 'DISPATCHED';
    public const STATUS_DELIVERED = 'DELIVERED';
    public const STATUS_FAILED = 'FAILED';
    public const STATUS_CANCELLED = 'CANCELLED';

    protected $table = 'routed_orders';

    protected $fillable = [
        'reseller_id',
        'product_order_id',
        'reseller_order_id',
        'total_amount',
        'total_wholesale_cost',
        'currency',
        'status',
        'failure_reason',
        'tracking_number',
        'carrier',
        'shipping_address',
        'is_split',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'total_wholesale_cost' => 'decimal:2',
        'shipping_address' => 'array',
        'is_split' => 'boolean',
    ];

    public function reseller(): BelongsTo
    {
        return $this->belongsTo(Reseller::class, 'reseller_id');
    }

    public function productOrder(): BelongsTo
    {
        return $this->belongsTo(ProductOrder::class, 'product_order_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(RoutedOrderItem::class, 'routed_order_id');
    }

    public function routings(): HasMany
    {
        return $this->hasMany(OrderRouting::class, 'routed_order_id')->orderBy('attempt_number');
    }
}
