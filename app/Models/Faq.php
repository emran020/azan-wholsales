<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    /**
     * web_id => storefront, and the permission that grants access to its FAQs.
     *
     * savers-b2b is 5, not 4: the sales/balance reports already use web_id 4
     * as their "Savers + Eurasia" filter value.
     */
    public const STOREFRONTS = [
        1 => ['label' => 'Saverspharma.com', 'permission' => 'faq-savers'],
        2 => ['label' => 'EurasiaSupplies.com', 'permission' => 'faq-eurasia'],
        3 => ['label' => 'Azan Wholesale', 'permission' => 'faq-azan'],
        5 => ['label' => 'Savers B2B', 'permission' => 'faq-savers-b2b'],
    ];

    protected $table = 'faqs';

    protected $fillable = [
        'web_id',
        'title',
        'title_bn',
        'descriptions',
        'descriptions_bn',
        'position',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'web_id' => 'integer',
        'position' => 'integer',
        'status' => 'integer',
    ];

    /**
     * Storefronts whose FAQs the user may manage, as web_id => label.
     *
     * @return array<int, string>
     */
    public static function storefrontsFor(?Authenticatable $user): array
    {
        if (! $user) {
            return [];
        }

        $storefronts = [];

        foreach (self::STOREFRONTS as $webId => $storefront) {
            if ($user->can($storefront['permission'])) {
                $storefronts[$webId] = $storefront['label'];
            }
        }

        return $storefronts;
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id');
    }

    public function getStorefrontLabelAttribute(): string
    {
        return self::STOREFRONTS[$this->web_id]['label'] ?? 'Unknown';
    }
}
