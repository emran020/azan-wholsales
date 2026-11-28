<?php

declare(strict_types=1);

namespace App\Models\WholesalerRouting;

use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Wholesaler extends Model
{
    use HasUuids, SoftDeletes;

    public const STATUS_ACTIVE = 'ACTIVE';
    public const STATUS_INACTIVE = 'INACTIVE';
    public const STATUS_SUSPENDED = 'SUSPENDED';

    protected $table = 'wholesalers';

    protected $fillable = [
        'name',
        'slug',
        'adapter_driver',
        'warehouse_id',
        'api_base_url',
        'api_credentials',
        'webhook_secret',
        'priority_score',
        'health_score',
        'rate_limit_per_min',
        'sync_interval_minutes',
        'supports_webhooks',
        'supports_cancel',
        'status',
        'last_synced_at',
    ];

    protected $casts = [
        'api_credentials' => 'encrypted:array',
        'webhook_secret' => 'encrypted',
        'priority_score' => 'integer',
        'health_score' => 'decimal:2',
        'rate_limit_per_min' => 'integer',
        'sync_interval_minutes' => 'integer',
        'supports_webhooks' => 'boolean',
        'supports_cancel' => 'boolean',
        'last_synced_at' => 'datetime',
    ];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function wholesalerProducts(): HasMany
    {
        return $this->hasMany(WholesalerProduct::class, 'wholesaler_id');
    }

    public function orderRoutings(): HasMany
    {
        return $this->hasMany(OrderRouting::class, 'wholesaler_id');
    }

    public function dedupReviews(): HasMany
    {
        return $this->hasMany(ProductDedupReview::class, 'wholesaler_id');
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }
}
