<?php

namespace App\Models;

use App\Models\Common\StockHistory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transfer extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];

    public function transfer_items(): HasMany
    {
        return $this->hasMany(TransferItem::class)
                    ->orderBy('id', 'desc');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function fromWarehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function toWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'to_warehouse_id');
    }

    public function biller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function forwardBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'forward_by');
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function adjustmentRequestBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adjustment_request_by');
    }

    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    public function adjustmentCompletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adjustment_completed_by');
    }


	public function updateuser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

	public function biller2(): BelongsTo
    {
		return $this->belongsTo(User::class, 'updated_by');
	}

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function stockMismatches()
    {
        return $this->hasMany(StockMismatch::class, 'transfer_id');
    }

    public function receivedStockHistory(): HasOne
    {
        return $this->hasOne(StockHistory::class, 'reference_id')
            ->where('action', 'departure');
    }
}
