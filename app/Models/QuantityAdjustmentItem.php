<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuantityAdjustmentItem extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];

    public function quantity_adjustment(): BelongsTo
    {
        return $this->belongsTo(QuantityAdjustment::class, 'quantity_adjustment_id');
    }
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function scopeWithAdjustmentItemFilters($query, $product_id)
    {
        // \Log::info($price);

        return $query->when($product_id, function ($query) use ($product_id) {

            $query->where('product_id', $product_id);
        });
    }
}
