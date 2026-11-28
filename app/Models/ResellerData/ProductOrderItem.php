<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductOrderItem extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(ProductOrder::class,'product_order_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class,'product_id');
    }
    
}
