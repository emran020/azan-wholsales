<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ComboProduct extends Model
{
    use SoftDeletes, HasFactory;
	protected $guarded = [];
	protected $table = 'combo_products';

	public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class,'product_id');
    }
}
