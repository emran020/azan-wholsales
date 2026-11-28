<?php

declare(strict_types=1);

namespace App\Models\WholesalerRouting;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoutedOrderItem extends Model
{
    use HasUuids;

    protected $table = 'routed_order_items';

    protected $fillable = [
        'routed_order_id',
        'master_product_id',
        'master_sku',
        'quantity',
        'fulfilled_quantity',
        'quoted_wholesale_price',
        'unit_reseller_price',
        'line_total',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'fulfilled_quantity' => 'integer',
        'quoted_wholesale_price' => 'decimal:2',
        'unit_reseller_price' => 'decimal:2',
        'line_total' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(RoutedOrder::class, 'routed_order_id');
    }

    public function masterProduct(): BelongsTo
    {
        return $this->belongsTo(MasterProduct::class, 'master_product_id');
    }

    public function routings(): HasMany
    {
        return $this->hasMany(OrderRouting::class, 'routed_order_item_id')->orderBy('attempt_number');
    }
}
