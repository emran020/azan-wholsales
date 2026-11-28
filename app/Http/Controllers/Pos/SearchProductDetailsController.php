<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Pos\Concerns\ResolvesSalePrice;
use App\Models\Product;
use App\Services\Pos\PosCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchProductDetailsController extends Controller
{
    use ResolvesSalePrice;

    public function __construct()
    {
        $this->middleware('permission:pos-create', ['only' => ['__invoke']]);
    }

    public function __invoke(Request $request, PosCacheService $posCache)
    {
        $productId   = (int) $request->id;
        $warehouseId = (int) $request->warehouse_id;
        $saleQty     = (int) $request->sale_quantity;
        $customerId  = $request->customer_id;
        $type        = (int) $request->type;
        $webId       = (int) $request->web_id;
        $today       = now()->toDateString();

        $product = Product::select(
                'products.id',
                'products.name',
                'products.sku',
                'products.cost_price',
                'products.last_cost_price',
                'products.brand_id',
                'products.product_type',
                'products.product_size_id',
                'products.product_color_id',
                'product_prices.*'

            )
            ->leftJoin('product_prices', function ($q) use ($warehouseId) {
                $q->on('product_prices.product_id', '=', 'products.id')
                ->where('product_prices.warehouse_id', $warehouseId)
                ->whereNull('product_prices.deleted_at');
            })
            ->where('products.id', $productId)
            ->first();

        if (!$product) {
            return response()->json(['msg' => 'Product not found!', 'data' => 0]);
        }

        $totalStock = $product->quantity;

        if ($warehouseId == 1) {
            $totalStock = DB::table('product_prices')
                ->where('product_id', $productId)
                ->whereNull('deleted_at')
                ->sum('quantity');

            if ($product->price === null) {
                $fallbackPrice = DB::table('product_prices')
                    ->where('product_id', $productId)
                    ->whereNull('deleted_at')
                    ->whereNotNull('price')
                    ->first();
                if ($fallbackPrice) {
                    $product->price = $fallbackPrice->price;
                    $product->cost_price = $product->cost_price ?? ($fallbackPrice->cost_price ?? 0);
                }
            }
        }

        if (!in_array($type, [2, 3]) && $product->product_type != 3 && ($totalStock === null || $totalStock <= 0)) {
            return response()->json(['msg' => 'Quantity not found!', 'data' => 0]);
        }

        $whCustData = ['warehouse_id' => $warehouseId];
        if (in_array($warehouseId, [2, 3]) || $warehouseId != 1) {
            $whCustData['shipping_charge'] = 0;
        }
        if (!empty($customerId)) {
            $whCustData['customer_id'] = $customerId;
        }
        $posCache->setWarehouseCustomer($whCustData);

        // Resolve the feature image on the already-loaded model instead of
        // firing a second Product::find(). `product_prices.*` can shadow
        // products.id, so restore the primary key before the S3 files lookup.
        $product->id = $productId;
        $resolvedImage = $product->resolveFeatureImage();
        $product->image = $resolvedImage['url'] ?? null;

        /** ---------------- REDIS PRODUCT LIST ---------------- */
        $posList = $posCache->getCartProducts();

        $key = $productId . '_' . $warehouseId;
        $staleKey = null;
        if (!isset($posList[$key])) {
            foreach ($posList as $existingKey => $existingItem) {
                if ((int)($existingItem['product_id'] ?? 0) === $productId) {
                    $posList[$key] = $existingItem;
                    $staleKey = $existingKey;
                    unset($posList[$existingKey]);
                    break;
                }
            }
        }

        $currentQty = $posList[$key]['sale_quantity'] ?? 0;
        if ($type === 1) {
            $saleQty = $currentQty + $saleQty;
        } elseif ($saleQty <= 0 && $currentQty > 0) {
            $saleQty = $currentQty;
        }

        /** ---------------- PRICE LOGIC (CENTRALIZED) ---------------- */
        $isWholesaleWarehouse = (in_array($warehouseId, [2, 3]) || $warehouseId != 1 || $webId == 3);
        if ($isWholesaleWarehouse && $request->filled('sale_price')) {
            $salePrice = (float) $request->sale_price;
            $isCustomPrice = true;
        } elseif ($isWholesaleWarehouse && !empty($posList[$key]['is_custom_price'])) {
            $salePrice = (float) $posList[$key]['sale_price'];
            $isCustomPrice = true;
        } else {
            $salePrice = $this->resolveSalePrice($product, $saleQty, $type, $webId, $today, $warehouseId);
            $isCustomPrice = $posList[$key]['is_custom_price'] ?? false;
        }
        //$offerPrice = max(0, $salePrice - $product->price);
        $posList[$key] = [
            'product_id'       => $productId,
            'warehouse_id'     => $warehouseId,
            'brand_id'         => $product->brand_id,
            'sku'              => $product->sku,
            'product_type'     => $product->product_type,
            'product_size_id'  => $product->product_size_id,
            'product_color_id' => $product->product_color_id,
            'name'             => $product->name,
            'image'            => $product->image,
            'cost_price'       => $product->cost_price,
            'price'            => $product->price,
            'price_2'          => $product->price_2,
            'unit_price'       => $this->resolveUnitPrice($product->price, $product->price_2, $warehouseId, $webId),
            'sale_price'       => $salePrice,
            'offer_price'      => $salePrice,
            'quantity'         => $totalStock,
            'sale_quantity'    => $saleQty,
            'tax_rate'         => $product->tax_rate,
            'offer_start_date' => $product->offer_start_date,
            'offer_end_date'   => $product->offer_end_date,
            'offer_price_2'    => $product->offer_price_2,
            'offer_start_date_2' => $product->offer_start_date_2,
            'offer_end_date_2'   => $product->offer_end_date_2,
            'special_price_eu' => $product->special_price_eu,
            'special_price_start_date_eu' => $product->special_price_start_date_eu,
            'special_price_end_date_eu' => $product->special_price_end_date_eu,
            'special_price_sh' => $product->special_price_sh,
            'special_price_start_date_sh' => $product->special_price_start_date_sh,
            'special_price_end_date_sh' => $product->special_price_end_date_sh,
            'tier_quantity_one'   => $product->tier_quantity_one,
            'tier_price_one'      => $product->tier_price_one,
            'tier_quantity_two'   => $product->tier_quantity_two,
            'tier_price_two'      => $product->tier_price_two,
            'tier_quantity_three' => $product->tier_quantity_three,
            'tier_price_three'    => $product->tier_price_three,
            'is_custom_price'  => $isCustomPrice,
            'customer_id'      => $customerId,
        ];

        $product->quantity = (int) $totalStock;

        // Persist only the touched item instead of rewriting the whole cart
        // hash on every keystroke.
        if ($staleKey !== null && $staleKey !== $key) {
            $posCache->removeCartItem((string) $staleKey);
        }
        $posCache->putCartItem($key, $posList[$key]);

        // Skip HasS3Upload's appended uploaded_files/file_urls: the POS
        // response only needs the product + price columns, and rebuilding the
        // file lists runs a query per upload field.
        $product->setAppends([]);

        return response()->json($product);
    }
}
