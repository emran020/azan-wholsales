<?php

declare(strict_types=1);

namespace App\Models\WholesalerRouting;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductDedupReview extends Model
{
    use HasUuids;

    public const STATUS_PENDING = 'PENDING';
    public const STATUS_LINKED = 'LINKED';
    public const STATUS_CREATED_NEW = 'CREATED_NEW';
    public const STATUS_REJECTED = 'REJECTED';

    protected $table = 'product_dedup_reviews';

    protected $fillable = [
        'wholesaler_id',
        'wholesaler_sku',
        'incoming_title',
        'incoming_upc_ean',
        'incoming_brand',
        'incoming_price',
        'incoming_stock',
        'suggested_master_product_id',
        'confidence_score',
        'status',
        'raw_payload',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'incoming_price' => 'decimal:2',
        'incoming_stock' => 'integer',
        'confidence_score' => 'decimal:2',
        'raw_payload' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function wholesaler(): BelongsTo
    {
        return $this->belongsTo(Wholesaler::class, 'wholesaler_id');
    }

    public function suggestedMasterProduct(): BelongsTo
    {
        return $this->belongsTo(MasterProduct::class, 'suggested_master_product_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
