<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ResellerPayment extends Model
{

    use SoftDeletes, HasFactory;
    protected $guarded = [];

    public function reseller(): BelongsTo
    {
        return $this->belongsTo(Reseller::class,'reseller_id');
    }
    public function order(): BelongsTo
    {
        return $this->belongsTo(ProductOrder::class,'sales_id');
    }

    public function paymentout(): BelongsTo
    {
        return $this->belongsTo(ResellerPaymentout::class, 'reseller_paymentout_id');
    }
}
