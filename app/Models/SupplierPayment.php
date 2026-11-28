<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierPayment extends Model
{
    use SoftDeletes, HasFactory;
    protected $guarded = [];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class, 'purchase_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
    public function scopeWithPaymentFilters($query, $start_date, $end_date, $warehouse_id)
    {
        return $query->when($start_date, function ($query) use ($start_date) {
            $query->where('date', '>=', $start_date);
        })
            ->when($end_date, function ($query) use ($end_date) {
                $query->where('date', '<=', $end_date);
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->whereHas('purchase', function ($q) use ($warehouse_id) {
                    $q->where('warehouse_id', $warehouse_id);
                });
            });
    }
}
