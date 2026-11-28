<?php

namespace App\Http\Controllers\Report;

use App\Exports\ProductQuantityAlertExport;
use App\Exports\ProductReportExport;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use Carbon\Carbon;

class ProductReportController extends Controller
{
     function __construct()
    {
        $this->middleware('permission:product-quantity-alert', ['only' => ['getProductQuantityAlerts']]);
        $this->middleware('permission:product-reports', ['only' => ['getProductReport']]);
    }


    public function getProductReport(Request $request)
    {
        $categories = Category::orderby('name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();
        $brand = Brand::orderby('brand_name', 'ASC')->get();
        // return $request->all();
        $per_page = \Request::get('per_page') ?: 100;

        $keyword = $request->keyword;

        if ($request->category_id) {

            $data = Product::with(['categories' => function ($query) use ($request) {
                    $query->select('categories.*')
                        ->join('category_product as cp', 'categories.id', '=', 'cp.category_id')
                        ->where('cp.category_id', $request->category_id);
                },
                'prs_item' => function ($query) use ($request) {
                    $query->groupBy('product_id')
                        ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id,
                        );
                },
                'ord_item' => function ($query) use ($request) {
                    $query->whereHas('order', function ($q) {
                            $q->where('order_status', '!=', 0);
                        })
                        ->groupBy('product_id')
                        ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold, sum(cost_price) as total_cost_price')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id,
                        );
                },
                'combo_ord_item' => function ($query) use ($request) {
                    $query->whereHas('order', function ($q) {
                            $q->where('order_status', '!=', 0);
                        })
                        ->groupBy('combo_products.product_id')
                        ->selectRaw('
                            combo_products.product_id,
                            sum(product_order_items.total_amount) as total_sold_amount,
                            sum(product_order_items.quantity * combo_products.offer_quantity) as total_sold,
                            sum(product_order_items.cost_price * combo_products.offer_quantity) as total_cost_price
                        ');
                    if ($request->start_date) {
                        $query->where('product_order_items.created_at', '>=', $request->start_date);
                    }
                    if ($request->end_date) {
                        $query->where('product_order_items.created_at', '<=', $request->end_date);
                    }
                    if ($request->warehouse_id) {
                        $query->where('product_order_items.warehouse_id', $request->warehouse_id);
                    }
                }, 'productPrice' => function ($query) {
                    $query->groupBy('product_id')
                        ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
                }
            ])->whereHas('categories', function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
                ->withProductFilters(
                    $request->product_id,
                    $request->brand_id
                )->paginate($per_page)
                ->withQueryString();

            
        } else {


            $data = Product::with([
                'productPrice' => function ($query) use ($request) {
                    if ($request->warehouse_id) {
                        $query->where('warehouse_id', $request->warehouse_id);
                    }
                    $query->groupBy('product_id')
                        ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
                }, 'prs_item' => function ($query) use ($request) {
                    $query->groupBy('product_id')
                        ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id
                        );
                }, 'ord_item' => function ($query) use ($request) {
                    $query->whereHas('order', function ($q) {
                            $q->where('order_status', '!=', 0);
                        })
                        ->groupBy('product_id')
                        ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(sale_quantity) as total_sold_quantity, sum(cost_price) as total_cost_price')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id
                        );
                },
                'combo_ord_item' => function ($query) use ($request) {
                    $query->whereHas('order', function ($q) {
                            $q->where('order_status', '!=', 0);
                        })
                        ->groupBy('combo_products.product_id')
                        ->selectRaw('
                            combo_products.product_id,
                            sum(product_order_items.total_amount) as total_sold_amount,
                            sum(product_order_items.quantity * combo_products.offer_quantity) as total_sold,
                            sum(product_order_items.cost_price * combo_products.offer_quantity) as total_cost_price
                        ');
                    if ($request->start_date) {
                        $query->where('product_order_items.created_at', '>=', $request->start_date);
                    }
                    if ($request->end_date) {
                        $query->where('product_order_items.created_at', '<=', $request->end_date);
                    }
                    if ($request->warehouse_id) {
                        $query->where('product_order_items.warehouse_id', $request->warehouse_id);
                    }
                },
            ])
                ->withProductFilters(
                    $request->product_id,
                    $request->brand_id
                )->paginate($per_page)
                ->withQueryString();


        }

        return view('admin.pages.reports.product.product-report', compact('data', 'categories', 'warehouse', 'brand'));
    }

	public function getProductSalesReturnReport(Request $request)
    {
        $categories = Category::orderby('name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();
        $brand = Brand::orderby('brand_name', 'ASC')->get();
        $per_page = \Request::get('per_page') ?: 100;

        $keyword = $request->keyword;

            $data = Product::with([
                'productPrice' => function ($query) use ($request) {
                    if ($request->warehouse_id) {
                        $query->where('warehouse_id', $request->warehouse_id);
                    }
                    $query->groupBy('product_id')
                        ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
                },'return_items' => function ($query) use ($request) {
					$query->groupBy('product_id')
                        ->selectRaw('product_id, sum(price) as total_return_amount, sum(quantity) as total_return')
                        ->WithFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id
                        );

				}, 'ord_item' => function ($query) use ($request) {
                    $query->whereHas('order', function ($q) {
                            $q->where('order_status', '!=', 0);
                        })
                        ->groupBy('product_id')
                        ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold, sum(cost_price) as total_cost_price')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id
                        );
                },
            ])
                ->withProductFilters(
                    $request->product_id,
                    $request->brand_id
                )->paginate($per_page)
                ->withQueryString();





		//return $data;
        $search_data = [
            'start_date' => $request->start_date ?? '',
            'end_date' => $request->end_date ?? '',
            'warehouse_id' => $request->warehouse_id ?? '',
            'brand_id' => $request->brand_id ?? '',
            'category_id' => $request->category_id ?? '',
            'product_id' => $request->product_id ?? '',
        ];

        $request->session()->put('product_report_search',  $search_data);
        return view('admin.pages.reports.product.product-sales-return-report', compact('data', 'categories', 'warehouse', 'brand'));
    }



    public function getProductReportExcel(Request $request)
    {
        $data = $this->getProductReportQuery($request)->get();

        $brands = Brand::whereIn('id', $request->brand_id ?? [])->pluck('brand_name')->implode(', ');
        $category = Category::find($request->category_id);
        $warehouse = Warehouse::find($request->warehouse_id);

        $filters = [
            'brand' => $brands ?: 'All',
            'category' => $category ? $category->name : 'All',
            'warehouse' => $warehouse ? $warehouse->name : 'All',
            'start_date' => $request->start_date ?? '',
            'end_date' => $request->end_date ?? date('Y-m-d'),
        ];

        $exl = Excel::download(new ProductReportExport($data, $filters), 'Product-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function getProductReportPdf(Request $request)
    {
        $data = $this->getProductReportQuery($request)->get();

        $brands = Brand::whereIn('id', $request->brand_id ?? [])->pluck('brand_name')->implode(', ');
        $category = Category::find($request->category_id);
        $warehouse = Warehouse::find($request->warehouse_id);

        $filters = [
            'brand' => $brands ?: 'All',
            'category' => $category ? $category->name : 'All',
            'warehouse' => $warehouse ? $warehouse->name : 'All',
            'start_date' => $request->start_date ?? '',
            'end_date' => $request->end_date ?? date('Y-m-d'),
        ];

        $pdf = PDF::loadView('admin.pages.reports.product.productReportPdf', [
            'data' => $data,
            'filters' => $filters,
        ]);
        return $pdf->download('Product-Report.pdf');
    }

    private function getProductReportQuery(Request $request)
    {
        if ($request->category_id) {
            $data = Product::with(['categories' => function ($query) use ($request) {
                    $query->select('categories.*')
                        ->join('category_product as cp', 'categories.id', '=', 'cp.category_id')
                        ->where('cp.category_id', $request->category_id);
                },
                'prs_item' => function ($query) use ($request) {
                    $query->groupBy('product_id')
                        ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id,
                        );
                },
                'ord_item' => function ($query) use ($request) {
                    $query->whereHas('order', function ($q) {
                            $q->where('order_status', '!=', 0);
                        })
                        ->groupBy('product_id')
                        ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold, sum(cost_price) as total_cost_price')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id,
                        );
                },
                'combo_ord_item' => function ($query) use ($request) {
                    $query->whereHas('order', function ($q) {
                            $q->where('order_status', '!=', 0);
                        })
                        ->groupBy('combo_products.product_id')
                        ->selectRaw('
                            combo_products.product_id,
                            sum(product_order_items.total_amount) as total_sold_amount,
                            sum(product_order_items.quantity * combo_products.offer_quantity) as total_sold,
                            sum(product_order_items.cost_price * combo_products.offer_quantity) as total_cost_price
                        ');
                    if ($request->start_date) {
                        $query->where('product_order_items.created_at', '>=', $request->start_date);
                    }
                    if ($request->end_date) {
                        $query->where('product_order_items.created_at', '<=', $request->end_date);
                    }
                    if ($request->warehouse_id) {
                        $query->where('product_order_items.warehouse_id', $request->warehouse_id);
                    }
                }, 'productPrice' => function ($query) {
                    $query->groupBy('product_id')
                        ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
                }
            ])->whereHas('categories', function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
                ->withProductFilters(
                    $request->product_id,
                    $request->brand_id
                );
        } else {
            $data = Product::with([
                'productPrice' => function ($query) use ($request) {
                    if ($request->warehouse_id) {
                        $query->where('warehouse_id', $request->warehouse_id);
                    }
                    $query->groupBy('product_id')
                        ->selectRaw('price,product_id,quantity, sum(price) as total_prooduct_price, sum(quantity) as total_product_quantity');
                }, 'prs_item' => function ($query) use ($request) {
                    $query->groupBy('product_id')
                        ->selectRaw('total_cost,product_id,quantity, sum(total_cost) as total_purchase_amount, sum(quantity) as total_purchase')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id
                        );
                }, 'ord_item' => function ($query) use ($request) {
                    $query->whereHas('order', function ($q) {
                            $q->where('order_status', '!=', 0);
                        })
                        ->groupBy('product_id')
                        ->selectRaw('total_amount,product_id,quantity,cost_price, sum(total_amount) as total_sold_amount, sum(sale_quantity) as total_sold_quantity, sum(cost_price) as total_cost_price')
                        ->withReportFilters(
                            $request->start_date,
                            $request->end_date,
                            $request->warehouse_id
                        );
                },
                'combo_ord_item' => function ($query) use ($request) {
                    $query->whereHas('order', function ($q) {
                            $q->where('order_status', '!=', 0);
                        })
                        ->groupBy('combo_products.product_id')
                        ->selectRaw('
                            combo_products.product_id,
                            sum(product_order_items.total_amount) as total_sold_amount,
                            sum(product_order_items.quantity * combo_products.offer_quantity) as total_sold,
                            sum(product_order_items.cost_price * combo_products.offer_quantity) as total_cost_price
                        ');
                    if ($request->start_date) {
                        $query->where('product_order_items.created_at', '>=', $request->start_date);
                    }
                    if ($request->end_date) {
                        $query->where('product_order_items.created_at', '<=', $request->end_date);
                    }
                    if ($request->warehouse_id) {
                        $query->where('product_order_items.warehouse_id', $request->warehouse_id);
                    }
                },
            ])
                ->withProductFilters(
                    $request->product_id,
                    $request->brand_id
                );
        }

        return $data;
    }

    public function getProductQuantityAlerts(Request $request)
    {
        $warehouse = Warehouse::all();
        $per_page = $request->per_page  ??  100;

        $result = ProductPrice::where('quantity', '<', 5)
            ->pluck('product_id')->toArray();

        // Row thumbnails resolve S3 first with a legacy fallback, so load both
        // sources up front instead of querying per row.
        $data = Product::with(['files', 'productImages', 'productPrices' => function ($query) {
            $query->with('warehouse');
        }])
            ->where('status', 1)
            ->whereIn('id', $result)
            ->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        // return   $data;
        // $request->session()->put('product_quantity_alert', $data);

        return view('admin.pages.reports.product.quantity-alerts', compact('data', 'warehouse'));
    }


    public function getProductQuantityAlertsByWarehouse(Request $request, $warehouse_id)
    {
        $warehouse = Warehouse::all();
        $result = ProductPrice::where('warehouse_id', $warehouse_id)
            ->where('quantity', '<', 5)
            ->pluck('product_id')->toArray();
        $per_page = \Request::get('per_page') ?: 30;
        $keyword = $request->keyword;
        // Row thumbnails resolve S3 first with a legacy fallback, so load both
        // sources up front instead of querying per row.
        $data = Product::with(['files', 'productImages', 'productPrices' => function ($query) {
            $query->with('warehouse');
        }])
            ->where('status', 1)
            ->whereIn('id', $result)
            ->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        $request->session()->put('search_warehouse', $result);

        return view('admin.pages.reports.product.quantity-alerts', compact('data', 'warehouse'));
    }

    public function getProductQuantityAlertsExcel(Request $request)
    {
        $search_warehouse = $request->session()->get('search_warehouse') ?? [];

        if (count($search_warehouse) > 0) {
            $data = Product::with(['productImages', 'productPrices' => function ($query) {
                $query->with('warehouse');
            }])
                ->where('status', 1)
                ->whereIn('id', $search_warehouse)
                ->orderBy('id', 'DESC')
                ->get();
        } else {

            $result = ProductPrice::where('quantity', '<', 5)
                ->pluck('product_id')->toArray();
            $data = Product::with(['productImages', 'productPrices' => function ($query) {
                $query->with('warehouse');
            }])
                ->where('status', 1)
                ->whereIn('id', $result)
                ->orderBy('id', 'DESC')
                ->get();
        }
        $exl = Excel::download(new ProductQuantityAlertExport($data), 'Product-quantity-alert.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function getProductQuantityAlertsPdf(Request $request)
    {
        // The session key this used to read is never written, so rebuild the
        // set the same way the Excel export does. Rows are handed to the view
        // as arrays, so the S3-first image URL is resolved here — the view has
        // no model left to call resolveFeatureImage() on.
        $search_warehouse = $request->session()->get('search_warehouse') ?? [];

        $query = Product::with(['files', 'productImages', 'productPrices' => function ($query) {
            $query->with('warehouse');
        }])->where('status', 1);

        if (count($search_warehouse) > 0) {
            $query->whereIn('id', $search_warehouse);
        } else {
            $lowStockIds = ProductPrice::where('quantity', '<', 5)
                ->pluck('product_id')->toArray();
            $query->whereIn('id', $lowStockIds);
        }

        $data = $query->orderBy('id', 'DESC')->get()
            ->map(function (Product $product): array {
                $row = $product->toArray();
                $row['feature_image_url'] = $product->resolveFeatureImage()['url'] ?? null;

                return $row;
            })
            ->all();

        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.product.quantity-alert-Pdf', ['data' => $data]);
        return $pdf->download('Product-Report.pdf');
    }
}
