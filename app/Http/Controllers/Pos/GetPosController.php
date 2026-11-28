<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\District;
use App\Models\Product;
use App\Models\TaxRate;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\Pos\PosCacheService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GetPosController extends Controller
{
    protected PosCacheService $posCache;

    public function __construct(PosCacheService $posCache)
    {
        $this->middleware('permission:pos-create', ['only' => ['__invoke']]);
        $this->posCache = $posCache;
    }

    public function __invoke(Request $request)
    {
        // Batch heal any cart thumbnail that is not already an absolute URL in Redis
        $this->refreshCartImageUrls();

        $cartProducts = $this->posCache->getCartProducts();
        $warehouseCustomer = $this->posCache->getWarehouseCustomer();

        // Resolve warehouse id: cached warehouse takes precedence, then auth user warehouse, fallback to 1
        $warehouseId = $warehouseCustomer['warehouse_id'] ?? (Auth::user()->warehouse_id ?? 1);

        // Wholesale warehouses (Azan Wholesale, Eurasia Wholesale, etc.) do not have shipping charges
        if ($warehouseId != 1) {
            $warehouseCustomer['shipping_charge'] = 0;
            $this->posCache->setWarehouseCustomer([
                'warehouse_id' => $warehouseId,
                'shipping_charge' => 0
            ]);
        }

        if (!empty($warehouseCustomer['customer_id'])) {
            $customer = \App\Models\Customer::find($warehouseCustomer['customer_id']);
            if ($customer) {
                $warehouseCustomer['customer_name'] = $customer->name . ' -- ' . $customer->phone;
                $warehouseCustomer['customer_phone'] = $customer->phone;
            }
        }

        // Fetch users (only needed columns)
        $users = User::select('id', 'name')
            ->where('status', 1)
            ->get();

        // Taxes with minimal select
        $taxes = TaxRate::select('id', 'name', 'rate')
            ->where('status', 1)
            ->orderBy('name', 'ASC')
            ->get();

        // Warehouses (only needed columns)
        $warehouses = Warehouse::select('id', 'name')
            ->where('status', 1)
            ->get();

        // Brands (limit columns and quantity)
        $brands = Brand::select('id', 'brand_name', 'logo')
            ->where('status', 1)
            ->latest('id')
            ->limit(30)
            ->get();

        // Districts (only needed columns)
        $districts = District::select('id', 'district_name')
            ->orderBy('district_name', 'ASC')
            ->get();

        // Categories (top level with eager-loaded nested subcategories)
        $categories = Category::select('id', 'name')
            ->where('status', 1)
            ->whereNull('parent_id')
            ->with(['subcategories' => function ($q) {
                $q->select('id', 'name', 'parent_id')
                    ->where('status', 1)
                    ->with(['subcategories' => function ($q2) {
                        $q2->select('id', 'name', 'parent_id')
                            ->where('status', 1);
                    }]);
            }])
            ->latest('id')
            ->limit(30)
            ->get();

        // Optimized product query with selective eager loading and weight column included
        if ($warehouseId == 1) {
            $products = Product::select('id', 'name', 'sku', 'status', 'weight')
                ->with([
                    'files',
                    'productImages',
                    'productPrices' => function ($query) {
                        $query->select('id', 'product_id', 'warehouse_id', 'quantity', 'price');
                    }
                ])
                ->where('status', 1)
                ->whereHas('productPrices', function ($q) {
                    $q->where('quantity', '>', 0);
                })
                ->latest('id')
                ->paginate(49);
        } else {
            $products = Product::select('id', 'name', 'sku', 'status', 'weight')
                ->with([
                    'files',
                    'productImages',
                    'productPrices' => function ($query) use ($warehouseId) {
                        $query->select('id', 'product_id', 'warehouse_id', 'quantity', 'price')
                            ->where('warehouse_id', $warehouseId);
                    }
                ])
                ->where('status', 1)
                ->whereHas('productPrices', function ($q) use ($warehouseId) {
                    $q->where('warehouse_id', $warehouseId)
                        ->where('quantity', '>', 0);
                })
                ->latest('id')
                ->paginate(49);
        }

        return view('admin.pages.pos.new-create', [
            'data' => [
                'taxes' => $taxes,
                'users' => $users,
                'warehouses' => $warehouses,
                'brands' => $brands,
                'categories' => $categories,
                'products' => $products,
                'districts' => $districts,
                'cart_products' => $cartProducts,
                'warehouse_customer' => $warehouseCustomer,
                'warehouse_id' => $warehouseId,
            ]
        ]);
    }

    /**
     * Re-resolve any cart thumbnail that is not already an absolute url,
     * using batch eager-loading to avoid N+1 queries.
     */
    private function refreshCartImageUrls(): void
    {
        $posList = $this->posCache->getCartProducts();

        if (empty($posList)) {
            return;
        }

        $idsToHeal = [];
        foreach ($posList as $key => $value) {
            if (!str_starts_with((string) ($value['image'] ?? ''), 'http')) {
                if (!empty($value['product_id'])) {
                    $idsToHeal[$key] = $value['product_id'];
                }
            }
        }

        if (empty($idsToHeal)) {
            return;
        }

        $products = Product::with(['files', 'productImages'])
            ->whereIn('id', array_unique($idsToHeal))
            ->get()
            ->keyBy('id');

        $healed = false;
        foreach ($idsToHeal as $key => $productId) {
            if (isset($products[$productId])) {
                $resolved = $products[$productId]->resolveFeatureImage();
                $posList[$key]['image'] = $resolved['url'] ?? null;
                $healed = true;
            }
        }

        if ($healed) {
            $this->posCache->setCartProducts($posList);
        }
    }
}

