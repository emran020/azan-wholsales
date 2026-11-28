<?php

namespace App\Services;

use App\Models\Common\StockHistory;
use Illuminate\Support\Facades\Auth;

class StockHistoryService
{
    /**
     * Log stock history (generic).
     *
     * @param  array  $data
     * @return \App\Models\Common\StockHistory
     */
    public static function log(array $data)
    {
        return StockHistory::create([
            'reference_id'      => $data['reference_id'] ?? null,
            'reference_type'    => $data['reference_type'] ?? null,
            'sku'               => $data['sku'],
            'product_id'        => $data['product_id'],
            'warehouse_id'      => $data['warehouse_id'],
            'user_id'           => $data['user_id'] ?? Auth::id(),
            'action'            => $data['action'],
            'old_quantity'      => $data['old_quantity'] ?? 0,
            'current_quantity'  => $data['current_quantity'] ?? 0,
            'change_quantity'   => $data['change_quantity'] ?? 0,
            'old_cost_price'    => $data['old_cost_price'] ?? 0,
            'cost_price'        => $data['cost_price'] ?? 0,
            'total_cost'        => $data['total_cost'] ?? 0,
            'note'              => $data['note'] ?? null,
        ]);
    }
}
