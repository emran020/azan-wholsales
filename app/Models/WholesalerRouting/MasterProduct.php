<?php

declare(strict_types=1);

namespace App\Models\WholesalerRouting;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterProduct extends Model
{
    use HasUuids, SoftDeletes;

    protected $table = 'master_products';

    protected $fillable = [
        'product_id',
        'master_sku',
        'title',
        'description',
        'brand_id',
        'category_id',
        'upc_ean',
        'mpn',
        'base_price',
        'total_available_stock',
        'currency',
        'is_active',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'total_available_stock' => 'integer',
        'is_active' => 'boolean',
    ];

    public function localProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function wholesalerProducts(): HasMany
    {
        return $this->hasMany(WholesalerProduct::class, 'master_product_id');
    }

    public function activeWholesalerProducts(): HasMany
    {
        return $this->wholesalerProducts()
            ->where('is_active', true)
            ->whereHas('wholesaler', fn ($q) => $q->where('status', Wholesaler::STATUS_ACTIVE));
    }
}
