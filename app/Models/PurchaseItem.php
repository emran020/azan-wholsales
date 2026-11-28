<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Services\MedicinePurchase\MedicinePurchasePackaging;

class PurchaseItem extends Model
{
    use SoftDeletes, HasFactory;

    protected $guarded = [];

    protected $casts = [
        'vat_on_free' => 'boolean',
        'medicine_packaging' => 'array',
    ];

    public function medicinePackaging(): array
    {
        if ($this->medicine_packaging !== null) {
            return $this->medicine_packaging;
        }

        // Legacy purchases have no historical packaging; retain their existing product-based display.
        $product = $this->product;

        return MedicinePurchasePackaging::snapshot(
            max(0, (int) $this->quantity - (int) $this->free_qty),
            (float) $this->tp,
            $product?->pack_size,
            $product?->box_size,
            $product?->unit?->name,
        );
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class, 'purchase_id');
    }

    public function trasfer(): BelongsTo
    {
        return $this->belongsTo(Transfer::class, 'transfer_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function tax_rate(): BelongsTo
    {
        return $this->belongsTo(TaxRate::class, 'tax_rate_id');
    }

    public function product_unit(): BelongsTo
    {
        return $this->belongsTo(ProductUnit::class, 'product_unit_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function scopeWithBrandFilters($query, $start_date, $end_date, $warehouse_id, $brand_id)
    {
        // \Log::info($price);

        return $query->when($start_date, function ($query) use ($start_date) {

            $query->where('created_at', '>=', $start_date.' 00:00:00');
        })
            ->when($end_date, function ($query) use ($end_date) {

                $query->where('created_at', '<=', $end_date.' 23:59:59');
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {

                $query->where('warehouse_id', $warehouse_id);
            })
            ->when($brand_id, function ($query) use ($brand_id) {

                $query->where('brand_id', $brand_id);
            });
    }

    public function scopeWithReportFilters($query, $start_date, $end_date, $warehouse_id)
    {
        // \Log::info($price);

        return $query->when($start_date, function ($query) use ($start_date) {

            $query->where('created_at', '>=', $start_date.' 00:00:00');
        })
            ->when($end_date, function ($query) use ($end_date) {

                $query->where('created_at', '<=', $end_date.' 23:59:59');
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {

                $query->where('warehouse_id', $warehouse_id);
            });
    }


    public function scopeWithFilters($query, $start_date, $end_date, $warehouse_id, $brand_id, $status)
    {
        // \Log::info($price);
        /*
        when status 0 then not run status Query for when filter
        thats why change status value
        */

        if ($status == 0 && $status!= null) {
            $status = -1;
        }

        return $query->when($start_date, function ($query) use ($start_date) {

            $query->where('created_at', '>=', $start_date);
        })
            ->when($end_date, function ($query) use ($end_date) {

                $query->where('created_at', '<=', $end_date);
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {

                $query->where('warehouse_id', $warehouse_id);
            })
			->when($brand_id, function ($query) use ($brand_id) {

                $query->where('brand_id', $brand_id);
            })
            ->when($status, function ($query) use ($status) {
                if ($status == -1) {
                    $query->where('status', 0);
                } else {
                    $query->where('status', $status);
                }
            });
    }
}
