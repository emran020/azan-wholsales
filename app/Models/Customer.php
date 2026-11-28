<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Authenticatable
{
    use SoftDeletes;
    use HasApiTokens, HasFactory, Notifiable;

    protected static $logName = 'Customer';
    protected static $logOnlyDirty = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'date_of_birth',
        'social_id',
        'social_type',
        'password',
        'status',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getAuthPassword()
    {
     return $this->customer_password;
    }

    public function customer_address(): HasOne
    {
        return $this->hasOne(CustomerAddress::class);
    }

    public function wishlists(): HasMany
    {
      return $this->hasMany(ProductWishlist::class);
    }
    
    public function product_orders(): HasMany
    {
        return $this->hasMany(ProductOrder::class);
    }
    public function product_order(): HasOne
    {
        return $this->hasOne(ProductOrder::class);
    }
    public function product_returns(): HasMany
    {
        return $this->hasMany(ProductReturn::class);
    }

    public function coupon(): HasMany
    {
        return $this->hasMany(Coupon::class);
    }
    public function customer_payment(): HasMany
    {
        return $this->hasMany(CustomerPayment::class);
    }
	public function customer_point(): HasMany
    {
        return $this->hasMany(CustomerPoint::class);
    }
    public function wholesaleCustomerPaymentHistory(): HasMany
    {
        return $this->hasMany(WholesaleCustomerPaymentHistory::class);
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class);
    }

    public function productCodes(): HasMany
    {
        return $this->hasMany(ProductCode::class);
    }

    public function customer_refunds(): HasMany
    {
        return $this->hasMany(CustomerRefund::class);
    }
}
