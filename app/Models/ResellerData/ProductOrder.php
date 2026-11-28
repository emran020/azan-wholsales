<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
class ProductOrder extends Model
{
    use SoftDeletes, HasFactory;
  
    protected $guarded = [];

    public function order_items(): HasMany
    {
        return $this->hasMany(ProductOrderItem::class);
    }

    public function user(): BelongsTo
    {
       return $this->belongsTo(User::class,'biller_id');
    }
    public function customer(): BelongsTo
    {
       return $this->belongsTo(Customer::class,'customer_id');
    }
    // public function product_order_details(): HasMany
    // {
    //     return $this->hasMany(ProductOrderItem::class);
    // }
    public function wharehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class,'warehouse_id');
    }
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class,'area_id');
    }
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class,'district_id');
    }
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class,'division_id');
    }
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class,'country_id');
    }
}
