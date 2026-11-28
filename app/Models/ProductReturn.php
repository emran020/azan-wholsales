<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProductReturn extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function product_return_item(): HasMany
    {
        return $this->hasMany(ProductReturnItem::class);
    }
    public function order(): BelongsTo
    {
        return $this->belongsTo(ProductOrder::class, 'order_id');
    }

    public function customer_refund(): HasOne
    {
        return $this->hasOne(CustomerRefund::class, 'return_id');
    }

    public function customer_refunds(): HasMany
    {
        return $this->hasMany(CustomerRefund::class, 'return_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class,'biller_id');
    }
    
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class,'customer_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function productunit(): BelongsTo
    {
        return $this->belongsTo(ProductUnit::class, 'product_unit_id');
    }

    public function order_tax(): BelongsTo
    {
        return $this->belongsTo(ordertax::class, 'order_tax_id');
    }

    public function tax_rate(): BelongsTo
    {
        return $this->belongsTo(TaxRate::class, 'tax_rate_id');
    }

    public function scopeWithFilters($query, $keyword, $warehouse_id, $customer_id)
    {
        $result = substr($keyword, 0, 4);

        if ($result == 'ORD-') {
            $lenth = strlen($keyword);
            if ($lenth == 19) {
                $rest = str_replace('ORD-', '', $keyword);
                $rest = substr($rest, 9);
            } else {
                $remove_number = $lenth - 7;
                $rest = substr($keyword, $remove_number);
            }
            $keyword = $rest;
            return $query->when($keyword, function ($query) use ($keyword) {
                $query->where("id", $keyword);
            });
        }else{
            return $query->when($keyword, function ($query) use ($keyword) {
                $query->orWhere("name", 'LIKE', "%$keyword%");
                $query->orWhere("phone", 'LIKE', "%$keyword%");
                $query->orWhere("reference_no", 'LIKE', "%$keyword%");
            });
        }
    }
    public function scopeWithReturnFilters($query, $start_date, $end_date, $warehouse_id)
    {
        // \Log::info($price);

        return $query->when($start_date, function ($query) use ($start_date) {

            $query->where('return_date', '>=', $start_date);
        })
            ->when($end_date, function ($query) use ($end_date) {

                $query->where('return_date', '<=', $end_date);
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {

                $query->where('warehouse_id', $warehouse_id);
            });
    }
}
