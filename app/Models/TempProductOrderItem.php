<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempTempProductOrderItem extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [''];

    public function order(): BelongsTo
    {
        return $this->belongsTo(TempProductOrder::class, 'product_order_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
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
    // scope for brand report
    public function scopeWithBrandFilters($query, $start_date, $end_date, $warehouse_id, $brand_id)
    {
        // \Log::info($price);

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
            });
    }
    public function scopeWithReportFilters($query, $start_date, $end_date, $warehouse_id)
    {
        // \Log::info($price);

        return $query->when($start_date, function ($query) use ($start_date) {

            $query->where('created_at', '>=', $start_date);
        })
            ->when($end_date, function ($query) use ($end_date) {

                $query->where('created_at', '<=', $end_date);
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {

                $query->where('warehouse_id', $warehouse_id);
            });
    }
}
