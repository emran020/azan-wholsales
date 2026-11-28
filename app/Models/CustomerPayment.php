<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomerPayment extends Model
{

    use SoftDeletes, HasFactory;
    protected $guarded = [];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class,'customer_id');
    }
    public function order(): BelongsTo
    {
        return $this->belongsTo(ProductOrder::class,'sales_id');
    }

    public function wholesale_customer_payment(): BelongsTo
    {
        return $this->belongsTo(WholesaleCustomerPaymentHistory::class,'wholesale_customer_payment_id');
    }

    public function reseller_payment_history(): BelongsTo
    {
        return $this->belongsTo(ResellerPaymentHistory::class, 'reseller_payment_history_id');
    }

    public function payment_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
