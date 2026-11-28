<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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

	public function district(): BelongsTo
	{
	    return $this->belongsTo(District::class, 'district_id');
	}
	public function scopeWithFilters($query, $keyword, $district_id)
    {
        return $query->when($keyword, function ($query) use ($keyword) {
            $query->where('name', 'LIKE', "%$keyword%")
            ->orWhere('bn_name', 'LIKE', "%$keyword%");
        })
		->when($district_id, function ($query) use ($district_id) {
            $query->where('district_id', $district_id);
        });
    }
}
