<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentInfo extends Model
{
    protected $fillable = [
        'reseller_id',
        'payment_method',
        'account_holder_name',
        'mobile_number',
        'bank_name',
        'account_number',
        'branch_name',
        'division_id',
        'district_id',
        'change_request',
        'status',
    ];
 public function reseller()
    {
        return $this->belongsTo(Reseller::class);
    }
}
