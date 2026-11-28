<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class WholesaleCustomerPaymentHistory extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];
    
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function customer_payments()
    {
        return $this->hasMany(CustomerPayment::class, 'wholesale_customer_payment_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
