<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReturnItem extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function biller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'biller_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function tax_rate(): BelongsTo
    {
        return $this->belongsTo(TaxRate::class, 'tax_rate_id');
    }
    
    public function product_return(): BelongsTo
    {
        return $this->belongsTo(ProductReturn::class, 'product_return_id');
    }
	public function scopeWithFilters($query, $startDate, $endDate, $warehouseId)
	{
		return $query->when($startDate, function ($query) use ($startDate) {
				$query->where('created_at', '>=', $startDate);
			})
			->when($endDate, function ($query) use ($endDate) {
				$query->where('created_at', '<=', $endDate);
			})
			->when($warehouseId, function ($query) use ($warehouseId) {
				$query->where('warehouse_id', $warehouseId);
			});
	}
}
