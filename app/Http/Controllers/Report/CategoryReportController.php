<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use App\Exports\CategoryReportExport;



class CategoryReportController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:categories-report', ['only' => ['getCategoryReport']]);
    }
    public function getCategoryReport(Request $request)
    {
        $categories = Category::orderby('name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();
        $per_page = $request->per_page ?? 10;
        if ($request->category_id) {
            $data = Category::with(['products' => function ($q) use ($request) {
                $q->with([
                    'prs_item' => function ($q) use ($request) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased')
                            ->withBrandFilters(
                                $request->start_date,
                                $request->end_date,
                                $request->warehouse_id,
                                $request->brand_id,
                            );
                    }, 'ord_item' => function ($q)  use ($request) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold')->withBrandFilters(
                                $request->start_date,
                                $request->end_date,
                                $request->warehouse_id,
                                $request->brand_id,
                            );
                    }
                ]);
            }])->orderby('name', 'ASC')
                ->where('id', $request->category_id)
                ->paginate($per_page, ['id', 'name'])->withQueryString();;
        } else {
            $data = Category::with(['products' => function ($q) use ($request) {
                $q->with([
                    'prs_item' => function ($q) use ($request) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased')
                            ->withBrandFilters(
                                $request->start_date,
                                $request->end_date,
                                $request->warehouse_id,
                                $request->brand_id,
                            );
                    }, 'ord_item' => function ($q)  use ($request) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold')->withBrandFilters(
                                $request->start_date,
                                $request->end_date,
                                $request->warehouse_id,
                                $request->brand_id,
                            );
                    }
                ]);
            }])
                ->orderby('name', 'ASC')
                ->paginate($per_page, ['id', 'name'])->withQueryString();;
        }

        $search_data = [];
        $search_data['category_id'] = $request->category_id ?? '';
        $search_data['start_date'] =  $request->start_date ?? '';
        $search_data['end_date'] =   $request->end_date ?? '';
        $search_data['warehouse_id'] =   $request->warehouse_id ?? '';
        $search_data['brand_id'] =   $request->brand_id ?? '';


        $request->session()->put('category_report', $search_data);

        return view('admin.pages.reports.category.category-report', compact('categories', 'warehouse', 'data'));
    }

    public function categoryExcel(Request $request)
    {
        $search_data = $request->session()->get('category_report');


        if ($search_data['category_id']) {
            $data = Category::with(['products' => function ($q) use ($request, $search_data) {
                $q->with([
                    'prs_item' => function ($q) use ($request, $search_data) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased')
                            ->withBrandFilters(
                                $search_data['start_date'],
                                $search_data['end_date'],
                                $search_data['warehouse_id'],
                                $search_data['brand_id'],
                            );
                    }, 'ord_item' => function ($q)  use ($request, $search_data) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold')->withBrandFilters(
                                $search_data['start_date'],
                                $search_data['end_date'],
                                $search_data['warehouse_id'],
                                $search_data['brand_id'],
                            );
                    }
                ]);
            }])->orderby('name', 'ASC')
                ->where('id', $search_data['category_id'])
                ->get(['id', 'name']);
        } else {
            $data = Category::with(['products' => function ($q) use ($request, $search_data) {
                $q->with([
                    'prs_item' => function ($q) use ($request, $search_data) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased')
                            ->withBrandFilters(
                                $search_data['start_date'],
                                $search_data['end_date'],
                                $search_data['warehouse_id'],
                                $search_data['brand_id'],
                            );
                    }, 'ord_item' => function ($q)  use ($request, $search_data) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold')->withBrandFilters(
                                $search_data['start_date'],
                                $search_data['end_date'],
                                $search_data['warehouse_id'],
                                $search_data['brand_id'],
                            );
                    }
                ]);
            }])
                ->orderby('name', 'ASC')
                ->get(['id', 'name']);
        }

        $exl = Excel::download(new CategoryReportExport($data), 'Category-Report.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function categoryPdf(Request $request)
    {
        $search_data = $request->session()->get('category_report');


        if ($search_data['category_id']) {
            $data = Category::with(['products' => function ($q) use ($request, $search_data) {
                $q->with([
                    'prs_item' => function ($q) use ($request, $search_data) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased')
                            ->withBrandFilters(
                                $search_data['start_date'],
                                $search_data['end_date'],
                                $search_data['warehouse_id'],
                                $search_data['brand_id'],
                            );
                    }, 'ord_item' => function ($q)  use ($request, $search_data) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold')->withBrandFilters(
                                $search_data['start_date'],
                                $search_data['end_date'],
                                $search_data['warehouse_id'],
                                $search_data['brand_id'],
                            );
                    }
                ]);
            }])->orderby('name', 'ASC')
                ->where('id', $search_data['category_id'])
                ->get(['id', 'name']);
        } else {
            $data = Category::with(['products' => function ($q) use ($request, $search_data) {
                $q->with([
                    'prs_item' => function ($q) use ($request, $search_data) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_cost, sum(total_cost) as total_purchased_amount, sum(quantity) as total_purchased')
                            ->withBrandFilters(
                                $search_data['start_date'],
                                $search_data['end_date'],
                                $search_data['warehouse_id'],
                                $search_data['brand_id'],
                            );
                    }, 'ord_item' => function ($q)  use ($request, $search_data) {
                        $q->groupBy('product_id')
                            ->selectRaw('product_id,quantity,total_amount, sum(total_amount) as total_sold_amount, sum(quantity) as total_sold')->withBrandFilters(
                                $search_data['start_date'],
                                $search_data['end_date'],
                                $search_data['warehouse_id'],
                                $search_data['brand_id'],
                            );
                    }
                ]);
            }])
                ->orderby('name', 'ASC')
                ->get(['id', 'name']);
        }

        $data =$data->toArray();
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.category.categoryReportPdf', $data);
        return $pdf->download('Category-Report.pdf');
    }
}
