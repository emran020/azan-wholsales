<?php

namespace App\Models\Campaign;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Campaign\CampaignOfferBanner;
use App\Models\Campaign\CampaignSpecialOffer;
use App\Models\SpecialOffer\SpecialOffer;

class CampaignOffer extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'campaign_offers';
    protected $fillable = [
        'title',
        'announcement',
        'slug',
        'user_id',
        'web_id',
        'start_date_time',
        'end_date_time',
        'special_offer_ids',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'special_offer_ids' => 'array',
    ];
    public function campaignPromo()
    {
        return $this->hasMany(CampaignPromo::class);
    }

    public function campaignOfferProduct()
    {
        return $this->hasMany(CampaignOfferProduct::class);
    }

    public function campaignSpecialOffers()
    {
        return $this->hasMany(CampaignSpecialOffer::class, 'campaign_offer_id');
    }

    /**
     * All banners (web + app)
     */
    public function banners()
    {
        return $this->hasMany(CampaignOfferBanner::class)->orderBy('sort_order');
    }

    /**
     * Web banners only
     */
    public function webBanners()
    {
        return $this->hasMany(CampaignOfferBanner::class)
                    ->where('type', 'web')
                    ->orderBy('sort_order');
    }

    /**
     * App banners only
     */
    public function appBanners()
    {
        return $this->hasMany(CampaignOfferBanner::class)
                    ->where('type', 'app')
                    ->orderBy('sort_order');
    }

    /**
     * Get the SpecialOffer records for the stored IDs.
     */
    public function getLinkedSpecialOffers()
    {
        if (empty($this->special_offer_ids)) {
            return collect();
        }
        return SpecialOffer::whereIn('id', $this->special_offer_ids)->get();
    }
}
