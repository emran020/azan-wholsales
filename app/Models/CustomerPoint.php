<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerPoint extends Model
{
    use SoftDeletes, HasFactory;
    protected $guarded = [];

	public function customer_point(): BelongsTo
    {
        return $this->belongsTo(Customer::class,'customer_id');
    }
    public function customers(): BelongsTo
    {
        return $this->belongsTo(Customer::class,'customer_id');
    }
    public function product_orders(): BelongsTo
    {
        return $this->belongsTo(ProductOrder::class,'product_orders_id');
    }
}
