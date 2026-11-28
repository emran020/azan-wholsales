<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasS3Upload;

class ResellerStore extends Model
{
    use SoftDeletes, HasFactory, HasS3Upload;

    protected array $uploadFields = [
        'logo' => [
            'multiple' => false,
            'folder' => 'public/reseller_stores/{id}/logo',
            'allowed' => ['jpg', 'jpeg', 'png', 'webp', 'gif', 'jfif', 'svg'],
            'max_size_kb' => 2048,
            'variants' => [
                'logo' => ['width' => 200, 'height' => 95],
            ],
        ],
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'reseller_id',
        'store_name',
        'store_type',
        'store_url',
        'store_phone',
        'store_address',
        'store_owner_nid',
        'trade_license',
        'store_zip_code',
        'store_country_id',
        'store_district_id',
        'store_division_id',
        'store_area_id',
        'approve_by',
        'logo',
        'status',
        'deactivation_type',
        'deactivated_at',
        'deactivation_reason',
        'reactivated_at',
        'dhaka_inside',
        'dhaka_outside',
        'shipping_charge_disable',
    ];

    protected $casts = [
        'shipping_charge_disable' => 'boolean',
        'deactivated_at' => 'datetime',
        'reactivated_at' => 'datetime',
    ];

    public function getLogoAttribute($value)
    {
        return $this->getFileUrl('logo') ?? $value;
    }

    /**
     * Define the relationship with the Reseller model (many-to-one).
     */
    public function reseller(): BelongsTo
    {
        return $this->belongsTo(Reseller::class, 'reseller_id', 'id');
    }

    public function resellerStoreAddresses(): HasMany
    {
        return $this->hasMany(ResellerStoreAddress::class, 'reseller_store_id', 'id');
    }

    public function primaryAddress()
    {
        return $this->hasOne(ResellerStoreAddress::class, 'reseller_store_id', 'id')
            ->where('type', 'primary');
    }

    /**
     * Define the relationship with the Division model (many-to-one).
     */
    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class, 'store_division_id', 'id');
    }

    /**
     * Define the relationship with the District model (many-to-one).
     */
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class, 'store_district_id', 'id');
    }

    /**
     * Define the relationship with the Area model (many-to-one).
     */
    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'store_area_id', 'id');
    }
}
