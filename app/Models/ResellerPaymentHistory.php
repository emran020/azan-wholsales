<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ResellerPaymentHistory extends Model
{
    use HasFactory;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $guarded = [];

    public function reseller()
    {
        return $this->belongsTo(Reseller::class, 'reseller_id', 'id');
    }

    public function customerPayments()
    {
        return $this->hasMany(CustomerPayment::class, 'reseller_payment_history_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
