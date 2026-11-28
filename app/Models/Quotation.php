<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quotation extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];

    public function quotation_items(): HasMany
    {
        return $this->hasMany(QuotationItem::class);
    }
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function biller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'biller_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function scopeWithQuotationFilters($query, $start_date, $end_date, $warehouse_id)
    {
        return $query->when($start_date, function ($query) use ($start_date) {
            $query->where('quotation_date', '>=', $start_date);
        })
            ->when($end_date, function ($query) use ($end_date) {
                $query->where('quotation_date', '<=', $end_date);
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {
                $query->where('warehouse_id', $warehouse_id);
            });
    }
}
