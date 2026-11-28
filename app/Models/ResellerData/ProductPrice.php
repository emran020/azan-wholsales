<?php

namespace App\Models\ResellerData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class ProductPrice extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $guarded = [];

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function scopeWithFilters($query, $min_price, $max_price)
    {
        // \Log::info($min_price);
        // return ($min_price);

        return $query->when($min_price, function ($query) use ($min_price) {
            $query->where('warehouse_id', 1)
                ->where('offer_price_2', '>', 0)
                ->whereDate('offer_start_date_2', '<=', Carbon::today()->toDateString())
                ->whereDate('offer_end_date_2', '>=', Carbon::today()->toDateString())
                ->where('offer_price_2', '>=', $min_price)
                ->where('price_2', '>=', $min_price);
        })
            ->when($max_price, function ($query) use ($max_price) {
                $query->where('warehouse_id', 1)
                    ->where('offer_price_2', '>', 0)
                    ->whereDate('offer_start_date_2', '<=', Carbon::today()->toDateString())
                    ->whereDate('offer_end_date_2', '>=', Carbon::today()->toDateString())
                    ->where('offer_price_2', '>=', $max_price)
                    ->where('price_2', '<=', $max_price);
            });
    }

}
