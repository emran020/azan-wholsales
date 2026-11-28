<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Model;

class ResellerProduct extends Model
{
    protected $fillable = [
        'product_id',
        'reseller_id',
        'reseller_store_id',
        'product_wholesale_price',
        'product_mrp_price',
        'product_reseller_price',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
	
	// ✅ Add this method
    public function productPrices()
    {
        return $this->hasManyThrough(
            \App\Models\ProductPrice::class,
            \App\Models\Product::class,
            'id', // foreign key on Product (intermediate)
            'product_id', // foreign key on ProductPrice
            'product_id', // local key on ResellerProduct
            'id' // local key on Product
        );
    }
}
