<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Income extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];

    public function sourceName(): BelongsTo
    {
        return $this->belongsTo(ChartItem::class, 'income_name_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function scopeWithFilters($query, $start_date, $end_date,$warehouse_id, $income_source, $income_source_id, $income_name_id, $transection_type, $web_id = null)
    {
        // \Log::info($price);

        return $query->when($start_date, function ($query) use ($start_date) {

            $query->where('income_date', '>=', $start_date);
        })
            ->when($end_date, function ($query) use ($end_date) {

                $query->where('income_date', '<=', $end_date);
            })
            ->when($warehouse_id, function ($query) use ($warehouse_id) {

                $query->where('warehouse_id', $warehouse_id);
            })
            ->when($income_source, function ($query) use ($income_source) {

                $query->where('income_source', $income_source);
            })
            ->when($income_source_id, function ($query) use ($income_source_id) {

                $query->where('income_source_id', $income_source_id);
            })
            ->when($income_name_id, function ($query) use ($income_name_id) {

                $query->where('income_name_id', $income_name_id);
            })
            ->when($transection_type, function ($query) use ($transection_type) {

                $query->where('transection_type', $transection_type);
            })
            ->when($web_id, function ($query) use ($web_id) {
                if ($web_id == 4) {
                    $query->whereIn('web_id', [1, 2]);
                } elseif ($web_id == 3) {
                    $query->where(function ($q) {
                        $q->where('web_id', 3)->orWhereNull('web_id');
                    });
                } else {
                    $query->where('web_id', $web_id);
                }
            });
    }
}
