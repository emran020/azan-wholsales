<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResellerPaymentout extends Model
{

    use SoftDeletes, HasFactory;
    protected $guarded = [];

    public function reseller(): BelongsTo
    {
        return $this->belongsTo(Reseller::class,'reseller_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(ResellerPayment::class, 'reseller_paymentout_id');
    }
   
    public function order(): BelongsTo
    {
        return $this->belongsTo(ProductOrder::class, 'order_id', 'id');
    }
    public function orderItems(): BelongsTo
    {
        return $this->belongsTo(ProductOrderItem::class, 'order_item_id', 'id');
    }
    public function invoice()
    {
        return $this->belongsTo(ResellerInvoice::class, 'invoice_id');
    }
   
    
}
