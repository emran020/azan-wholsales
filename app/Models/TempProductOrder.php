<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class TempProductOrder extends Model
{
    use SoftDeletes, HasFactory;

    protected $guarded = [];


    protected static function boot()
    {
        parent::boot();

        static::deleted(function ($order) {
            $order->order_items()->delete();
        });
    }

    public function order_items(): HasMany
    {
        return $this->hasMany(TempProductOrderItem::class);
    }

    public function order_items_by_id(): HasMany
    {
        return $this->hasMany(TempProductOrderItem::class, 'order_id');
    }
    public function customer_payments(): HasMany
    {
        return $this->hasMany(CustomerPayment::class, 'sales_id');
    }
    public function customer_payment(): HasOne
    {
        return $this->hasOne(CustomerPayment::class, 'sales_id');
    }
	
	public function reseller_payments(): HasMany
    {
        return $this->hasMany(ResellerPayment::class, 'sales_id');
    }
    public function reseller_payment(): HasOne
    {
        return $this->hasOne(ResellerPayment::class, 'sales_id');
    }
    public function product_returns(): HasMany
    {
        return $this->hasMany(ProductReturn::class, 'order_id');
    }
    public function product_return(): HasOne
    {
        return $this->hasOne(ProductReturn::class, 'order_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'biller_id');
    }
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
    // public function product_order_details(): HasMany
    // {
    //     return $this->hasMany(TempProductOrderItem::class);
    // }
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'district_id');
    }
    public function billing_area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
    public function billing_district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'district_id');
    }
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'division_id');
    }
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function tax_rate(): BelongsTo
    {
        return $this->belongsTo(TaxRate::class, 'tax_rate_id');
    }
    public function product_delivery(): HasOne
    {
        return $this->hasOne(ProductDelivery::class);
    }

    public function scopeWithFilters($query, $start_date, $end_date, $warehouse_id, $order_status)
    {
        /*when status 0 then not run starus Query for when filter
        thats why change status value
        */
        if ($order_status == 0 && $order_status != null) {
            $order_status = -1;
        }

        return $query->when($start_date, function ($query) use ($start_date) {

            $query->where('order_date', '>=', $start_date);
        })
            ->when($end_date, function ($query) use ($end_date) {

                $query->where('order_date', '<=', $end_date);
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {

                $query->where('warehouse_id', $warehouse_id);
            })
            ->when($order_status, function ($query) use ($order_status) {
                if ($order_status == -1) {
                    $query->where('order_status', 0);
                } else {
                    $query->where('order_status', $order_status);
                }
            });
    }

    public function scopeWithSaleFilters($query, $keyword)
    {
        $result = substr($keyword, 0, 4);
        $lenth = strlen($keyword);
        if ($result == 'ORD-') {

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
        }
        // elseif($lenth<7 && $lenth>2){
        // 	$keyword = "$keyword";
        // 	$keyword = (int)$keyword;
        // 	return $query->when($keyword, function ($query) use ($keyword) {
        //         $query->where("id", $keyword);
        //     });
        // } 
        else {
            
            if (ctype_digit($keyword) && strlen($keyword) >= 3 && strlen($keyword) <= 6) {
                // Filter by numeric ID
                return $query->where("id", $keyword);
            } else {
                return $query->when($keyword, function ($query) use ($keyword) {
                    $query->where("name", 'LIKE', "%$keyword%");
                    $query->orWhere("phone", 'LIKE', "%$keyword%");
                    $query->orWhere("reference_no", 'LIKE', "%$keyword%");
                });
            }
        }
    }
}
