<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResellerStoresInfo extends Model
{
    use SoftDeletes;
    protected $table = 'reseller_stores';

    protected $fillable = [
        'reseller_id',
        'store_name',
        'store_type',
        'store_url',
        // 'store_owner_nid',
        // 'trade_license',
        'store_phone',
        'store_address',
        'store_country_id',
        'store_district_id',
        'store_division_id',
        'approve_by',
        'logo',
        'status',
        'store_zip_code',
    ];


    public function reseller()
    {
        return $this->belongsTo(ResellerInfo::class);
    }
   
   
}
