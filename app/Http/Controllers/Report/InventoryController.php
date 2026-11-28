<?php

namespace App\Http\Controllers\Report;

use App\Exports\AllInventoryReportExport;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Report\Inventory\InventoryReportIndexController;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use App\Exports\InventoryExport;
use App\Exports\LowInventoryExport;
use App\Exports\LowInventoryReportExport;
use App\Models\Brand;
use App\Models\Category;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:inventory-summary', ['only' => ['index']]);
        $this->middleware('permission:low-inventory', ['only' => ['low_inventory']]);
    }
    private function getCategoryAndDescendantIds($categoryId)
    {
        if (!$categoryId) {
            return [];
        }

        $categoryIds = [(int) $categoryId];
        $currentLevel = [$categoryId];

        while (!empty($currentLevel)) {
            $nextLevel = DB::table('categories')
                ->whereIn('parent_id', $currentLevel)
                ->whereNull('deleted_at')
                ->pluck('id')
                ->toArray();

            if (empty($nextLevel)) {
                break;
            }

            $categoryIds = array_merge($categoryIds, $nextLevel);
            $currentLevel = $nextLevel;
        }

        return array_unique($categoryIds);
    }

    use \EurasiaCore\Support\Traits\InteractsWithProductListing;

    public function index(Request $request)
    {
        return app(InventoryReportIndexController::class)($request);
    }



    public function allInventoryExcel(Request $request)
    {
        $group_by = $request->group_by ?? 0;
        $quantity_sort = strtolower($request->quantity_sort ?? ($request->qty_sort ?? ''));
        $categoryIds = $request->category_id ? $this->getCategoryAndDescendantIds($request->category_id) : [];

        if ($group_by) {
            $data = DB::table('products')
                ->select([
                    'products.id',
                    'products.name',
                    'products.sku',
                    'products.cost_price',
                    'products.wholesale_price',
                    'brands.brand_name',
                    'product_colors.name as color_name',
                    'product_sizes.name as size_name',
                    DB::raw('SUM(product_prices.quantity) as quantity'),
                    DB::raw('(SELECT purchase_cost FROM purchase_items WHERE purchase_items.product_id = products.id ORDER BY id DESC LIMIT 1) as last_purchase_cost'),
                ])
                ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
                ->join('brands', 'brands.id', '=', 'products.brand_id')
                ->leftJoin('product_colors', 'product_colors.id', '=', 'products.product_color_id')
                ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.product_size_id');

            if ($request->product_id) {
                $data->where('products.id', $request->product_id);
            }

            if ($request->warehoue_id && $request->warehoue_id != 'all') {
                $data->where('product_prices.warehouse_id', $request->warehoue_id);
            }

            if ($request->brand_id) {
                $data->where('products.brand_id', $request->brand_id);
            }

            if (!empty($categoryIds)) {
                $data->whereExists(function ($q) use ($categoryIds) {
                    $q->select(DB::raw(1))
                        ->from('category_product')
                        ->whereColumn('category_product.product_id', 'products.id')
                        ->whereIn('category_product.category_id', $categoryIds);
                });
            }

            $data = $data->where('products.product_type', 1)
                ->where('products.publish', 1)
                ->groupBy('products.id', 'products.name', 'products.sku', 'products.cost_price', 'products.wholesale_price', 'brands.brand_name', 'product_colors.name', 'product_sizes.name')
                ->having(DB::raw('SUM(product_prices.quantity)'), '>', 0);

            if (in_array($quantity_sort, ['asc', 'desc'])) {
                $data->orderBy(DB::raw('SUM(product_prices.quantity)'), $quantity_sort);
            }

            $data = $data->get();
        } else {
            $data = DB::table('products')
                ->select('products.id', 'products.name', 'products.sku', 'products.cost_price', 'products.wholesale_price', 'product_prices.price', 'product_prices.price_2', 'product_prices.offer_price', 'product_prices.offer_start_date', 'product_prices.offer_end_date', 'product_prices.offer_price_2', 'product_prices.offer_start_date_2', 'product_prices.offer_end_date_2', 'product_prices.quantity', 'warehouses.name as warehouse_name', 'brands.brand_name', 'product_colors.name as color_name', 'product_sizes.name as size_name', DB::raw('(SELECT purchase_cost FROM purchase_items WHERE purchase_items.product_id = products.id ORDER BY id DESC LIMIT 1) as last_purchase_cost'))
                ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
                ->join('brands', 'brands.id', '=', 'products.brand_id')
                ->leftJoin('product_colors', 'product_colors.id', '=', 'products.product_color_id')
                ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.product_size_id');

            if ($request->product_id) {
                $data->where('products.id', $request->product_id);
            }

            if ($request->warehoue_id && $request->warehoue_id != 'all') {
                $data->where('product_prices.warehouse_id', $request->warehoue_id);
            }

            if ($request->brand_id) {
                $data->where('products.brand_id', $request->brand_id);
            }

            if (!empty($categoryIds)) {
                $data->whereExists(function ($q) use ($categoryIds) {
                    $q->select(DB::raw(1))
                        ->from('category_product')
                        ->whereColumn('category_product.product_id', 'products.id')
                        ->whereIn('category_product.category_id', $categoryIds);
                });
            }

            $data = $data->where('products.product_type', 1)->where('products.publish', 1)->where('product_prices.quantity', '>', '0');

            if (in_array($quantity_sort, ['asc', 'desc'])) {
                $data->orderBy('product_prices.quantity', $quantity_sort);
            }

            $data = $data->get();
        }

        if ($data->isNotEmpty()) {
            $this->hydrateWarehouseSalePriceStats($data, 3, 'id', 'avg_sale_price', 'last_sale_price');
        }

        $exl = Excel::download(new AllInventoryReportExport($data), 'All Inventory Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function allInventoryPdf(Request $request)
    {
        $group_by = $request->group_by ?? 0;
        $quantity_sort = strtolower($request->quantity_sort ?? ($request->qty_sort ?? ''));
        $categoryIds = $request->category_id ? $this->getCategoryAndDescendantIds($request->category_id) : [];

        if ($group_by) {
            $data = DB::table('products')
                ->select([
                    'products.id',
                    'products.name',
                    'products.sku',
                    'products.cost_price',
                    'products.wholesale_price',
                    'brands.brand_name',
                    'product_colors.name as color_name',
                    'product_sizes.name as size_name',
                    DB::raw('SUM(product_prices.quantity) as quantity'),
                    DB::raw('(SELECT purchase_cost FROM purchase_items WHERE purchase_items.product_id = products.id ORDER BY id DESC LIMIT 1) as last_purchase_cost'),
                ])
                ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
                ->join('brands', 'brands.id', '=', 'products.brand_id')
                ->leftJoin('product_colors', 'product_colors.id', '=', 'products.product_color_id')
                ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.product_size_id');

            if ($request->product_id) {
                $data->where('products.id', $request->product_id);
            }

            if ($request->warehoue_id && $request->warehoue_id != 'all') {
                $data->where('product_prices.warehouse_id', $request->warehoue_id);
            }

            if ($request->brand_id) {
                $data->where('products.brand_id', $request->brand_id);
            }

            if (!empty($categoryIds)) {
                $data->whereExists(function ($q) use ($categoryIds) {
                    $q->select(DB::raw(1))
                        ->from('category_product')
                        ->whereColumn('category_product.product_id', 'products.id')
                        ->whereIn('category_product.category_id', $categoryIds);
                });
            }

            $data = $data->where('products.product_type', 1)
                ->where('products.publish', 1)
                ->groupBy('products.id', 'products.name', 'products.sku', 'products.cost_price', 'products.wholesale_price', 'brands.brand_name', 'product_colors.name', 'product_sizes.name')
                ->having(DB::raw('SUM(product_prices.quantity)'), '>', 0);

            if (in_array($quantity_sort, ['asc', 'desc'])) {
                $data->orderBy(DB::raw('SUM(product_prices.quantity)'), $quantity_sort);
            }

            $data = $data->get();
        } else {
            $data = DB::table('products')
                ->select('products.id', 'products.name', 'products.sku', 'products.cost_price', 'products.wholesale_price','product_prices.price', 'product_prices.price_2', 'product_prices.offer_price', 'product_prices.offer_start_date', 'product_prices.offer_end_date', 'product_prices.offer_price_2', 'product_prices.offer_start_date_2', 'product_prices.offer_end_date_2', 'product_prices.quantity', 'warehouses.name as warehouse_name', 'brands.brand_name', 'product_colors.name as color_name', 'product_sizes.name as size_name', DB::raw('(SELECT purchase_cost FROM purchase_items WHERE purchase_items.product_id = products.id ORDER BY id DESC LIMIT 1) as last_purchase_cost'))
                ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
                ->join('brands', 'brands.id', '=', 'products.brand_id')
                ->leftJoin('product_colors', 'product_colors.id', '=', 'products.product_color_id')
                ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.product_size_id');

            if ($request->product_id) {
                $data->where('products.id', $request->product_id);
            }

            if ($request->warehoue_id && $request->warehoue_id != 'all') {
                $data->where('product_prices.warehouse_id', $request->warehoue_id);
            }

            if ($request->brand_id) {
                $data->where('products.brand_id', $request->brand_id);
            }

            if (!empty($categoryIds)) {
                $data->whereExists(function ($q) use ($categoryIds) {
                    $q->select(DB::raw(1))
                        ->from('category_product')
                        ->whereColumn('category_product.product_id', 'products.id')
                        ->whereIn('category_product.category_id', $categoryIds);
                });
            }

            $data = $data->where('products.product_type', 1)->where('products.publish', 1)->where('product_prices.quantity', '>', '0');

            if (in_array($quantity_sort, ['asc', 'desc'])) {
                $data->orderBy('product_prices.quantity', $quantity_sort);
            }

            $data = $data->get();
        }

        if ($data->isNotEmpty()) {
            $this->hydrateWarehouseSalePriceStats($data, 3, 'id', 'avg_sale_price', 'last_sale_price');
        }

        $productFilter = $request->product_id ? Product::find($request->product_id) : null;
        $categoryFilter = $request->category_id ? Category::find($request->category_id) : null;
        $brandFilter = $request->brand_id ? Brand::find($request->brand_id) : null;
        $warehouseFilter = ($request->warehoue_id && $request->warehoue_id != 'all') ? Warehouse::find($request->warehoue_id) : null;

        $subWarehouseName = match ((string) $request->sub_warehouse_id) {
            '1' => 'Savers Hall',
            '2' => 'Eurasia Supplies',
            default => 'All',
        };

        $quantitySortLabel = match ($quantity_sort) {
            'asc' => 'Low to High (ASC)',
            'desc' => 'High to Low (DESC)',
            default => 'Default',
        };

        $filterInfo = [
            'product'       => $productFilter ? ($productFilter->name . ($productFilter->sku ? " ({$productFilter->sku})" : '')) : 'All Products',
            'category'      => $categoryFilter ? $categoryFilter->name : 'All Categories',
            'brand'         => $brandFilter ? $brandFilter->brand_name : 'All Brands',
            'warehouse'     => $warehouseFilter ? ucfirst($warehouseFilter->name) : 'All Warehouses',
            'sub_warehouse' => $request->warehoue_id == 1 ? $subWarehouseName : null,
            'view_mode'     => $group_by ? 'Group by Product' : 'Warehouse-wise',
            'quantity_sort' => $quantitySortLabel,
            'generated_at'  => date('d M, Y h:i A'),
        ];

        view()->share('data', $data);
        view()->share('filterInfo', $filterInfo);
        $data = $data->toArray();
        $pdf = PDF::loadView('admin.pages.reports.inventory.allInventoryPdf', $data);
        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('All Inventory Report.pdf');
    }
    public function inventory_details(Request $request)
    {
        $warehouseId = $request->warehoue_id;

        if ($warehouseId != 'all') {
            $warehouse = Warehouse::find($warehouseId);
        } else {
            $warehouse = 'All';
        }

        if ($warehouseId == 'all') {
            $products = ProductPrice::with([
                'product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                },
                'warehouse'
            ])->orderBy('product_id', 'ASC')->get();
        } else {
            $products = ProductPrice::where('warehouse_id', $warehouseId)
                ->with([
                    'product' => function ($query) {
                        $query->with('brand', 'productColor', 'productSize');
                    },
                    'warehouse'
                ])->orderBy('product_id', 'ASC')->get();
        }
        return view('admin.pages.reports.inventory.inventory-report', compact('products', 'warehouseId', 'warehouse'));
    }

    public function export($warehouse)
    {
        // return "ok";
        if ($warehouse != 'all') {
            $data['warehouse'] = Warehouse::find($warehouse);
        } else {
            $data['warehouse'] = 'All';
        }

        if ($warehouse == 'all') {
            $data['products'] = ProductPrice::with([
                'product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                },
                'warehouse'
            ])->orderBy('product_id', 'ASC')->get();
        } else {
            $data['products'] = ProductPrice::where('warehouse_id', $warehouse)
                ->with([
                    'product' => function ($query) {
                        $query->with('brand', 'productColor', 'productSize');
                    },
                    'warehouse'
                ])->orderBy('product_id', 'ASC')->get();
        }
        $exl = Excel::download(new InventoryExport($data), 'Inventory.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function pdf($warehouse)
    {
        if ($warehouse != 'all') {
            $data['warehouse'] = Warehouse::find($warehouse);
        } else {
            $data['warehouse'] = 'All';
        }

        if ($warehouse == 'all') {
            $data['products'] = ProductPrice::with([
                'product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                },
                'warehouse'
            ])->orderBy('product_id', 'ASC')->get();
        } else {
            $data['products'] = ProductPrice::where('warehouse_id', $warehouse)
                ->with([
                    'product' => function ($query) {
                        $query->with('brand', 'productColor', 'productSize');
                    },
                    'warehouse'
                ])->orderBy('product_id', 'ASC')->get();
        }
        // return Excel::download(new InventoryExport($data), 'Inventory.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.inventory.pdf', $data);

        return $pdf->download('Inventory.pdf');
    }

    public function low_inventory(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;
        $keyword = $request->keyword;
        $warehouse = Warehouse::orderBy('name', 'DESC')->get();
        $brands = Brand::get();
        $products = DB::table('products')
            ->select('products.id', 'products.name', 'products.sku', 'products.cost_price', 'product_prices.price', 'product_prices.price_2', 'product_prices.quantity', 'warehouses.name as warehouse_name', 'brands.brand_name', 'product_colors.name as color_name', 'product_sizes.name as size_name')
            ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
            ->join('brands', 'brands.id', '=', 'products.brand_id')
            ->leftJoin('product_colors', 'product_colors.id', '=', 'products.product_color_id')
            ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.product_size_id');

        if ($request->product_id) {
            $products->where('products.id', $request->product_id);
        }

        if ($request->warehoue_id) {
            $products->where('product_prices.warehouse_id', $request->warehoue_id);
        }

        if ($request->brand_id) {
            $products->where('products.brand_id', $request->brand_id);
        }
        $products = $products->where('products.publish', 1)
            ->where('product_prices.quantity', '<', '5')
            ->paginate($per_page)
            ->withQueryString();

        $low_inventory_search = [];
        $low_inventory_search['warehoue_id'] = $request->warehoue_id ?? '';
        $low_inventory_search['brand_id'] = $request->brand_id ?? '';

        $request->session()->put('low_inventory_search', $low_inventory_search);
        return view('admin.pages.reports.inventory.low-inventory', compact('warehouse', 'products', 'brands'));
    }
    public function lowInventoryExcel(Request $request)
    {
        $products_search = $request->session()->get('low_inventory_search');

        $products = DB::table('products')
            ->select('products.name', 'products.sku', 'products.cost_price', 'product_prices.price', 'product_prices.price_2', 'product_prices.quantity', 'warehouses.name as warehouse_name', 'brands.brand_name', 'product_colors.name as color_name', 'product_sizes.name as size_name')
            ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
            ->join('brands', 'brands.id', '=', 'products.brand_id')
            ->leftJoin('product_colors', 'product_colors.id', '=', 'products.product_color_id')
            ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.product_size_id');
        if ($products_search['warehoue_id']) {
            $products->where('product_prices.warehouse_id', $products_search['warehoue_id']);
        }

        if ($products_search['brand_id']) {
            $products->where('products.brand_id', $products_search['brand_id']);
        }
        $data = $products->where('products.publish', 1)
            ->where('product_prices.quantity', '<', '5')
            ->get();
        $exl = Excel::download(new LowInventoryReportExport($data), 'Low Inventory Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function lowInventoryPdf(Request $request)
    {
        $products_search = $request->session()->get('low_inventory_search');

        $products = DB::table('products')
            ->select('products.name', 'products.sku', 'products.cost_price', 'product_prices.price', 'product_prices.price_2', 'product_prices.quantity', 'warehouses.name as warehouse_name', 'brands.brand_name', 'product_colors.name as color_name', 'product_sizes.name as size_name')
            ->join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->join('warehouses', 'warehouses.id', '=', 'product_prices.warehouse_id')
            ->join('brands', 'brands.id', '=', 'products.brand_id')
            ->leftJoin('product_colors', 'product_colors.id', '=', 'products.product_color_id')
            ->leftJoin('product_sizes', 'product_sizes.id', '=', 'products.product_size_id');
        if ($products_search['warehoue_id']) {
            $products->where('product_prices.warehouse_id', $products_search['warehoue_id']);
        }

        if ($products_search['brand_id']) {
            $products->where('products.brand_id', $products_search['brand_id']);
        }
        $data = $products->where('products.publish', 1)
            ->where('product_prices.quantity', '<', '5')
            ->get();
        view()->share('data', $data);
        $data = $data->toArray();

        $pdf = PDF::loadView('admin.pages.reports.inventory.lowInventoryPdf', $data);

        return $pdf->download('Low Inventory Report.pdf');
    }
    public function low_inventory_details(Request $request)
    {
        $warehouseId = $request->warehoue_id;

        if ($warehouseId != 'all') {
            $warehouse = Warehouse::find($warehouseId);
        } else {
            $warehouse = 'All';
        }

        if ($warehouseId == 'all') {
            $products = ProductPrice::where('quantity', '<=', 5)->with([
                'product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                },
                'warehouse'
            ])->orderBy('product_id', 'ASC')->get();
        } else {
            $products = ProductPrice::where('warehouse_id', $warehouseId)->where('quantity', '<=', 5)
                ->with([
                    'product' => function ($query) {
                        $query->with('brand', 'productColor', 'productSize');
                    },
                    'warehouse'
                ])->orderBy('product_id', 'ASC')->get();
        }
        return view('admin.pages.reports.inventory.low-inventory-report', compact('products', 'warehouseId', 'warehouse'));
    }
    public function excel($warehouse)
    {
        if ($warehouse != 'all') {
            $data['warehouse'] = Warehouse::find($warehouse);
        } else {
            $data['warehouse'] = 'All';
        }

        if ($warehouse == 'all') {
            $data['products'] = ProductPrice::where('quantity', '<=', 2)->with([
                'product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                },
                'warehouse'
            ])->orderBy('product_id', 'ASC')->get();
        } else {
            $data['products'] = ProductPrice::where('warehouse_id', $warehouse)->where('quantity', '<=', 2)
                ->with([
                    'product' => function ($query) {
                        $query->with('brand', 'productColor', 'productSize');
                    },
                    'warehouse'
                ])->orderBy('product_id', 'ASC')->get();
        }
        $exl = Excel::download(new LowInventoryExport($data), 'Low-Inventory.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function low_pdf($warehouse)
    {
        if ($warehouse != 'all') {
            $data['warehouse'] = Warehouse::find($warehouse);
        } else {
            $data['warehouse'] = 'All';
        }

        if ($warehouse == 'all') {
            $data['products'] = ProductPrice::where('quantity', '<=', 5)->with([
                'product' => function ($query) {
                    $query->with('brand', 'productColor', 'productSize');
                },
                'warehouse'
            ])->orderBy('product_id', 'ASC')->get();
        } else {
            $data['products'] = ProductPrice::where('warehouse_id', $warehouse)->where('quantity', '<=', 5)
                ->with([
                    'product' => function ($query) {
                        $query->with('brand', 'productColor', 'productSize');
                    },
                    'warehouse'
                ])->orderBy('product_id', 'ASC')->get();
        }
        // return Excel::download(new LowInventoryExport($data), 'Low-Inventory.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.inventory.low-pdf', $data);

        return $pdf->download('Low-Inventory.pdf');
    }
}
