<?php

namespace App\Models\Common;

use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\Purchase;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockHistory extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'reference_id');
    }

    public function sale()
    {
        return $this->belongsTo(ProductOrder::class, 'reference_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function getReferenceAttribute()
    {
        if ($this->reference_type == 'purchase') {
            return $this->purchase;
        } elseif ($this->reference_type == 'sale') {
            return $this->sale;
        } elseif ($this->reference_type == 'adjustment') {
            return $this->adjustment;
        }

        return null;
    }

    public function adjustment()
    {
        return $this->belongsTo(\App\Models\QuantityAdjustment::class, 'reference_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }


    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }


    public function biller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
