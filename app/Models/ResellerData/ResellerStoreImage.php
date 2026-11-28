<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Model;

class ResellerStoreImage extends Model
{

    protected $table = 'reseller_store_images';

    protected $fillable = ['reseller_store_id', 'image', 'title'];
}
