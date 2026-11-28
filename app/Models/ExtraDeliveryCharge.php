<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExtraDeliveryCharge extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'extra_delivery_charges';

    protected $fillable = [
        'order_id',
        'reseller_id',
        'reseller_store_id',
        'old_shipping_charge',
        'extra_shipping_charge',
        'total_shipping_charge',
        'reason',
        'created_by',
    ];

    protected $casts = [
        'old_shipping_charge'   => 'decimal:2',
        'extra_shipping_charge' => 'decimal:2',
        'total_shipping_charge' => 'decimal:2',
    ];

    /**
     * Relationship to the order.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(ProductOrder::class, 'order_id');
    }

    /**
     * Relationship to the reseller.
     */
    public function reseller(): BelongsTo
    {
        return $this->belongsTo(Reseller::class, 'reseller_id');
    }

    /**
     * Relationship to the reseller store.
     */
    public function resellerStore(): BelongsTo
    {
        return $this->belongsTo(ResellerStore::class, 'reseller_store_id');
    }

    /**
     * Relationship to the user who created this charge record.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

