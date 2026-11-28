<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Pos\Concerns\ResolvesSalePrice;
use App\Services\Pos\PosCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GetTotalAmountQuantityController extends Controller
{
    use ResolvesSalePrice;

    public function __construct()
    {
        $this->middleware('permission:pos-create', ['only' => ['__invoke']]);
    }

    public function __invoke(Request $request, PosCacheService $posCache)
    {
        $warehouseId = (int) $request->warehouse_id;
        $webId       = (int) $request->web_id;
        $today       = now()->toDateString();

        $data = [
            'sale_quantity' => 0,
            'sale_amount'   => 0,
            'unit_price'    => 0,
            'offer_price'   => 0,
            'discount'      => 0,
        ];

        $posList = $posCache->getCartProducts();

        if (empty($posList)) {
            return response()->json($data);
        }

        // Batch-heal cached items that are missing offer_start_date_2 /
        // offer_end_date_2: one query per warehouse instead of one per item.
        $idsByWarehouse = [];
        foreach ($posList as $key => $value) {
            if (!array_key_exists('offer_start_date_2', $value) && !empty($value['product_id'])) {
                $wh = $warehouseId ?: ($value['warehouse_id'] ?? 1);
                $idsByWarehouse[$wh][] = (int) $value['product_id'];
            }
        }

        $healedPrices = [];
        foreach ($idsByWarehouse as $wh => $productIds) {
            $rows = DB::table('product_prices')
                ->whereIn('product_id', array_unique($productIds))
                ->where('warehouse_id', $wh)
                ->whereNull('deleted_at')
                ->get(['product_id', 'offer_start_date_2', 'offer_end_date_2']);

            foreach ($rows as $row) {
                $healedPrices[$wh][$row->product_id] = $row;
            }
        }

        $changed = false;

        foreach ($posList as $key => $value) {
            if (!array_key_exists('offer_start_date_2', $value) && !empty($value['product_id'])) {
                $wh  = $warehouseId ?: ($value['warehouse_id'] ?? 1);
                $pp  = $healedPrices[$wh][$value['product_id']] ?? null;
                if ($pp) {
                    $posList[$key]['offer_start_date_2'] = $pp->offer_start_date_2;
                    $posList[$key]['offer_end_date_2']   = $pp->offer_end_date_2;
                    $value['offer_start_date_2']         = $pp->offer_start_date_2;
                    $value['offer_end_date_2']           = $pp->offer_end_date_2;
                    $changed = true;
                }
            }

            // Recalculate sale price for each item if not custom price for wholesale
            $isWholesaleItem = in_array($warehouseId, [2, 3]) || $warehouseId != 1 || in_array($value['warehouse_id'] ?? 0, [2, 3]) || ($value['warehouse_id'] ?? 0) != 1 || $webId == 3;
            if (!empty($value['is_custom_price']) && $isWholesaleItem) {
                $salePrice = (float) $value['sale_price'];
            } else {
                $productObj = (object) $value;
                $salePrice  = $this->resolveSalePrice($productObj, $value['sale_quantity'], 1, $webId, $today, $warehouseId);

                // Update cache if price changed
                if ($posList[$key]['sale_price'] != $salePrice) {
                    $posList[$key]['sale_price']  = $salePrice;
                    $posList[$key]['offer_price'] = $salePrice;
                    $changed = true;
                }
            }

            $unitPrice = $this->resolveUnitPrice(
                $value['price'] ?? null,
                $value['price_2'] ?? null,
                $value['warehouse_id'] ?? $warehouseId,
                $webId
            );
            $data['unit_price']    += $unitPrice;
            $data['offer_price']   += $salePrice;
            $data['discount']      += $salePrice > 0 ? max(0, ($unitPrice - $salePrice) * $value['sale_quantity']) : 0;
            $data['sale_quantity'] += $value['sale_quantity'];
            $data['sale_amount']   += $value['sale_quantity'] * $salePrice;
        }

        // Only touch Redis when the heal/price recalculation actually changed
        // something, avoiding a full cart rewrite on every keystroke.
        if ($changed) {
            $posCache->setCartProducts($posList);
        }

        return response()->json($data);
    }
}
