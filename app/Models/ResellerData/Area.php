<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Area extends Model
{
    use SoftDeletes, HasFactory;
   
    protected $guarded = [];

	public function product_order(): HasMany
	{
	    return $this->hasmany(ProductOrder::class);
	}

}
