<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductDelivery extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];

    public function product_order(): BelongsTo
    {
        return $this->belongsTo(ProductOrder::class,'product_order_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function admin_user(): BelongsTo
    {
        return $this->belongsTo(User::class,'created_by');
    }
}
