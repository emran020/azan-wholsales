<?php

declare(strict_types=1);

namespace App\Models\WholesalerRouting;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WholesalerProduct extends Model
{
    use HasUuids;

    protected $table = 'wholesaler_products';

    protected $fillable = [
        'wholesaler_id',
        'master_product_id',
        'wholesaler_sku',
        'wholesaler_title',
        'current_stock',
        'reserved_stock',
        'wholesale_price',
        'previous_wholesale_price',
        'is_active',
        'raw_metadata',
        'last_synced_at',
    ];

    protected $casts = [
        'current_stock' => 'integer',
        'reserved_stock' => 'integer',
        'wholesale_price' => 'decimal:2',
        'previous_wholesale_price' => 'decimal:2',
        'is_active' => 'boolean',
        'raw_metadata' => 'array',
        'last_synced_at' => 'datetime',
    ];

    public function wholesaler(): BelongsTo
    {
        return $this->belongsTo(Wholesaler::class, 'wholesaler_id');
    }

    public function masterProduct(): BelongsTo
    {
        return $this->belongsTo(MasterProduct::class, 'master_product_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'wholesaler_product_id');
    }
}
