<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseReturn extends Model
{
    use SoftDeletes, HasFactory;
    protected $guarded = [];

    public function purchase_return_item(): HasMany
    {
        return $this->hasMany(PurchaseReturnItem::class);
    }
    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class,'purchase_id');
    }
    public function order(): BelongsTo
    {
        return $this->belongsTo(ProductOrder::class,'order_id');
    }
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
    public function supplierPayments(): BelongsTo
    {
        return $this->belongsTo(SupplierPayment::class, 'supplier_id');
    }
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
    public function biller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'biller_id');
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function scopeWithFilters($query, $keyword, $warehouse_id, $supplier_id)
    {
        if ($keyword) {
            $keyword = trim($keyword);
            $result = substr($keyword, 0, 4);

            if ($result == 'PRS-') {
                preg_match('/(\d+)$/', $keyword, $matches);
                $rest = !empty($matches) ? (int)$matches[1] : 0;
                $query->where("purchase_id", $rest);
            } else {
                $query->where(function ($q) use ($keyword) {
                    if (is_numeric($keyword)) {
                        $q->where("id", (int)$keyword)
                          ->orWhere("purchase_id", (int)$keyword);
                    }
                    $q->orWhere("purchase_return_date", 'LIKE', "%$keyword%");
                    $q->orWhere("reference_no", 'LIKE', "%$keyword%");
                    $q->orWhereHas('supplier', function ($subQuery) use ($keyword) {
                        $subQuery->where('name', 'LIKE', "%$keyword%")
                            ->orWhere('company', 'LIKE', "%$keyword%")
                            ->orWhere('phone', 'LIKE', "%$keyword%");
                    });
                });
            }
        }
        
        return $query->when($warehouse_id, function ($query) use ($warehouse_id) {
            $query->where("warehouse_id", "LIKE", "%$warehouse_id%");
        })->when($supplier_id, function ($query) use ($supplier_id) {
            $query->where("supplier_id", "LIKE", "%$supplier_id%");
        });
    }
    public function scopeWithPurchaseReturnFilters($query, $start_date, $end_date, $warehouse_id)
    {
        // \Log::info($price);

        return $query->when($start_date, function ($query) use ($start_date) {

            $query->where('purchase_return_date', '>=', $start_date);
        })
            ->when($end_date, function ($query) use ($end_date) {

                $query->where('purchase_return_date', '<=', $end_date);
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {

                $query->where('warehouse_id', $warehouse_id);
            });
    }

}