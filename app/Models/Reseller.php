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
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'deactivated_at' => 'datetime',
        'reactivated_at' => 'datetime',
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
