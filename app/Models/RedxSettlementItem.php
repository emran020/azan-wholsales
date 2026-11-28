<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\ProductOrder;

class RedxSettlementItem extends Model
{
    protected $guarded = [];

    public function settlement()
    {
        return $this->belongsTo(RedxSettlement::class, 'redx_settlement_id');
    }

    public function product_order()
    {
        return $this->belongsTo(ProductOrder::class);
    }
}
