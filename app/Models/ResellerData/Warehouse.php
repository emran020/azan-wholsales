<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warehouse extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $guarded = [];


    public function productPrice(): HasMany
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function productQuantity(): HasMany
    {
        return $this->hasMany(ProductQuantity::class);
    }
    
    public function product_order(): HasMany
    {
        return $this->hasMany(ProductOrder::class);
    }
}
