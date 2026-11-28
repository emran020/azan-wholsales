<?php

declare(strict_types=1);

namespace App\Models\WholesalerRouting;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderRouting extends Model
{
    use HasUuids;

    public const STATUS_RETRYING = 'RETRYING';
    public const STATUS_SUCCESS = 'SUCCESS';
    public const STATUS_FAILED = 'FAILED';
    public const STATUS_CANCELLED = 'CANCELLED';

    protected $table = 'order_routings';

    protected $fillable = [
        'routed_order_id',
        'routed_order_item_id',
        'wholesaler_id',
        'wholesaler_product_id',
        'wholesaler_order_id',
        'attempt_number',
        'allocated_quantity',
        'actual_unit_cost',
        'status',
        'error_code',
        'response_payload',
        'latency_ms',
    ];

    protected $casts = [
        'attempt_number' => 'integer',
        'allocated_quantity' => 'integer',
        'actual_unit_cost' => 'decimal:2',
        'response_payload' => 'array',
        'latency_ms' => 'integer',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(RoutedOrder::class, 'routed_order_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(RoutedOrderItem::class, 'routed_order_item_id');
    }

    public function wholesaler(): BelongsTo
    {
        return $this->belongsTo(Wholesaler::class, 'wholesaler_id');
    }

    public function wholesalerProduct(): BelongsTo
    {
        return $this->belongsTo(WholesalerProduct::class, 'wholesaler_product_id');
    }
}
