<?php

namespace App\Models\SpecialOffer;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class SpecialOfferProduct extends Model
{
    use HasFactory;

    protected $table = 'special_offer_products';

    protected $fillable = [
        'special_offer_id',
        'product_id',
    ];

    /**
     * Get the special offer that owns the product link.
     */
    public function specialOffer()
    {
        return $this->belongsTo(SpecialOffer::class, 'special_offer_id');
    }

    /**
     * Get the product associated with the special offer link.
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
