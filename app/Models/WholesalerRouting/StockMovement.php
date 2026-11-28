<?php

declare(strict_types=1);

namespace App\Models\WholesalerRouting;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use HasUuids;

    public const TYPE_SYNC_IN = 'SYNC_IN';
    public const TYPE_RESERVED = 'RESERVED';
    public const TYPE_COMMITTED = 'COMMITTED';
    public const TYPE_RELEASED = 'RELEASED';
    public const TYPE_AUDIT = 'AUDIT';

    public $timestamps = false;

    protected $table = 'stock_movements';

    protected $fillable = [
        'wholesaler_product_id',
        'movement_type',
        'quantity',
        'before_stock',
        'after_stock',
        'reference_type',
        'reference_id',
        'notes',
        'created_by',
        'created_at',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'before_stock' => 'integer',
        'after_stock' => 'integer',
        'created_at' => 'datetime',
    ];

    public function wholesalerProduct(): BelongsTo
    {
        return $this->belongsTo(WholesalerProduct::class, 'wholesaler_product_id');
    }
}
