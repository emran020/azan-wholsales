<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use SoftDeletes, HasFactory;
    protected $guarded = [];

    public function productReceiveds(): HasMany
    {
        return $this->hasMany(ProductReceived::class);
    }

    public function supplier_payment(): HasMany
    {
        return $this->hasMany(SupplierPayment::class);
    }

    public function purchase(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }
    public function purchas(): HasOne
    {
        return $this->hasOne(Purchase::class);
    }
    public function purchase_return(): HasMany
    {
        return $this->hasMany(PurchaseReturn::class);
    }
}
