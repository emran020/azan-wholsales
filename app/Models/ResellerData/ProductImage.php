<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
class ProductImage extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $guarded = [];

    public function product(): belongsTo
    {
        return $this->belongsTo(Product::class,'product_id');
    }
}
