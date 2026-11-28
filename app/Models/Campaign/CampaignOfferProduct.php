<?php

namespace App\Models\Campaign;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CampaignOfferProduct extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'campaign_offer_products';
    protected $fillable = [
        'title',
        'user_id',
        'campaign_offer_id',
        'button_text',
        'button_url',
        'background_color',
        'type',
        'product_ids',
        'brand_ids',
        'category_ids',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'product_ids' => 'array',
        'brand_ids' => 'array',
        'category_ids' => 'array',
    ];
}
