<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Reseller;
use App\Models\WholesalerRouting\MasterProduct;
use App\Services\WholesalerRouting\ResellerPricingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductCatalogController extends Controller
{
    public function __construct(
        private readonly ResellerPricingService $pricing,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        /** @var Reseller $reseller */
        $reseller = $request->attributes->get('authenticated_reseller');
        $limit = max(1, min(100, (int) $request->integer('limit', 20)));
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category');
        $inStockOnly = $request->boolean('in_stock', false);

        $query = MasterProduct::query()->where('is_active', true);

        if (is_array($reseller->allowed_category_ids) && $reseller->allowed_category_ids !== []) {
            $query->whereIn('category_id', $reseller->allowed_category_ids);
        }

        if ($categoryId !== null && $categoryId !== '') {
            $query->where('category_id', (int) $categoryId);
        }

        if ($inStockOnly) {
            $query->where('total_available_stock', '>', 0);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('master_sku', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('upc_ean', 'like', "%{$search}%");
            });
        }

        $paginator = $query->orderByDesc('total_available_stock')->paginate($limit);

        $data = $paginator->getCollection()->map(function (MasterProduct $product) use ($reseller): array {
            $quote = $this->pricing->quoteAndLock($reseller, $product);

            return [
                'master_sku' => $product->master_sku,
                'title' => $product->title,
                'upc_ean' => $product->upc_ean,
                'category_id' => $product->category_id,
                'available_stock' => (int) $product->total_available_stock,
                'reseller_price' => $quote['reseller_price'],
                'currency' => $product->currency ?: config('wholesaler-routing.routing.default_currency', 'BDT'),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'site' => config('wholesaler-routing.site_name', 'satronga.com'),
            'data' => $data,
            'pagination' => [
                'page' => $paginator->currentPage(),
                'limit' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }

    public function stock(Request $request, string $sku): JsonResponse
    {
        /** @var Reseller $reseller */
        $reseller = $request->attributes->get('authenticated_reseller');

        $product = MasterProduct::query()
            ->where('master_sku', $sku)
            ->where('is_active', true)
            ->first();

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product SKU not found.',
            ], 404);
        }

        if (is_array($reseller->allowed_category_ids) && $reseller->allowed_category_ids !== [] && ! in_array($product->category_id, $reseller->allowed_category_ids, false)) {
            return response()->json([
                'success' => false,
                'message' => 'This SKU is outside your allowed categories.',
            ], 403);
        }

        $quote = $this->pricing->quoteAndLock($reseller, $product);

        return response()->json([
            'success' => true,
            'master_sku' => $product->master_sku,
            'in_stock' => (int) $product->total_available_stock > 0,
            'total_quantity' => (int) $product->total_available_stock,
            'reseller_price' => $quote['reseller_price'],
            'currency' => $product->currency ?: config('wholesaler-routing.routing.default_currency', 'BDT'),
        ]);
    }
}
