<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuotationItem extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class,'quotation_id');
    }
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class,'product_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(brand::class,'brand_id');
    }

    public function product_color(): BelongsTo
    {
        return $this->belongsTo(ProductColor::class,'product_color_id');
    }

    public function product_size(): BelongsTo
    {
        return $this->belongsTo(ProductSize::class,'product_size_id');
    }
}
