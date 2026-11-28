<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
class Reseller extends Authenticatable
{
    use SoftDeletes, HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'phone', 'email', 'nid', 'password', 'status',
        'admin_status', 'deactivation_type', 'deactivated_at', 'deactivation_reason', 'reactivated_at',
        'reseller_percentage', 'is_percentage', 'packet_size_id', 'avatar',
        'api_key', 'api_secret_hash', 'margin_type', 'margin_value',
        'webhook_url', 'webhook_secret', 'split_allowed', 'max_slippage_percent',
        'price_lock_minutes', 'rate_limit_per_min', 'allowed_category_ids', 'api_status',
    ];

    protected $hidden = ['password', 'remember_token', 'api_secret_hash', 'webhook_secret'];

    protected $casts = [
        'deactivated_at' => 'datetime',
        'reactivated_at' => 'datetime',
        'margin_value' => 'decimal:2',
        'max_slippage_percent' => 'decimal:2',
        'price_lock_minutes' => 'integer',
        'rate_limit_per_min' => 'integer',
        'split_allowed' => 'boolean',
        'allowed_category_ids' => 'array',
        'webhook_secret' => 'encrypted',
    ];

    protected $dates = ['deleted_at']; // Ensure soft delete works

    public function packetSize(): BelongsTo
    {
        return $this->belongsTo(PacketSize::class, 'packet_size_id');
    }

    public function resellerStores(): HasOne
    {
        return $this->hasOne(ResellerStore::class, 'reseller_id', 'id');
    }

    public function stores(): HasMany
    {
        return $this->hasMany(ResellerStore::class, 'reseller_id', 'id');
    }

    public function resellerStoreAddresses(): HasManyThrough
    {
        return $this->hasManyThrough(ResellerStoreAddress::class, ResellerStore::class, 'reseller_id', 'reseller_store_id', 'id', 'id');
    }

    public function resellerInvoices(): HasMany
    {
        return $this->hasMany(ResellerInvoice::class, 'reseller_id', 'id');
    }

    public function getAuthPassword()
    {
        return $this->password;
    }
}
