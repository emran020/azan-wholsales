<?php

namespace App\Http\Controllers\Report;

use App\Exports\AllItemExport;
use App\Exports\AllProductReportExport;
use App\Exports\AllSalesReportExport;
use App\Exports\SalesExport;
use App\Exports\SalesItemExport;
use App\Exports\SalesReportProductExport;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Exports\SaleProfitExport;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class SalesReportController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:report-by-sale', ['only' => ['saleReport']]);
        $this->middleware('permission:sale-report-by-product', ['only' => ['getProductReport']]);
        $this->middleware('permission:sale-report-by-item', ['only' => ['getItem']]);

        $this->middleware('permission:sale-profit', ['only' => ['saleProfit']]);
    }


    public function index()
    {
        //
    }

    public function saleProfit(Request $request)
    {
        $start_date = $request->start_date ?: date('Y-m-d');
        $end_date = $request->end_date ?: date('Y-m-d');
        $per_page = $request->get('per_page', 100);
        $warehouses = Warehouse::orderBy('name', 'ASC')->get();
		$web_id=$request->web_id ?? '';
		$traffic_source=$request->traffic_source ?? '';
		$note_text=$request->note_text ?? '';

        if ($request->order_status == null) {
            $request_order_status = array(0, 3);
        } else {
            $request_order_status = array();
        }
        // Get sale data (paginated)
        $query = ProductOrder::with(['order_items' => function ($query) {
            $query->with(['product:id,cost_price', 'product.comboProducts']);
        }, 'warehouse', 'customer', 'user'])
            ->withFilters($start_date, $end_date, $request->warehouse_id, $web_id, $traffic_source, $note_text, $request->order_status)
            ->whereNotIn('order_status', $request_order_status)
            ->orderBy('id', 'DESC');

        $data = $query->paginate($per_page)->withQueryString();

        // Get total profit data (same logic as balanceReport)
        $total_data = $this->getSaleProfitData(
            $start_date,
            $end_date,
            $request->warehouse_id,
			$web_id,  
			$traffic_source,    
			$note_text,         
            $request->order_status
        );

        //return $total_data;

       // $request->session()->put('sale_data', $data);

        return view('admin.pages.reports.sales.sales-profit', compact('warehouses', 'data', 'total_data'));
    }

    /*private function getSaleProfitData($start_date, $end_date, $warehouse_id = null, $order_status = null)
    {
        if ($order_status == null) {
            $request_order_status = array(0, 3);
        } else {
            $request_order_status = array();
        }
        $query = ProductOrder::with(['order_items' => function ($query) {
            $query->with(['product:id,cost_price', 'product.comboProducts']);
        }])
            ->withFilters($start_date, $end_date, $warehouse_id, $order_status)
            ->whereNotIn('order_status', $request_order_status) // only completed orders
            ->orderBy('id', 'DESC');

        return $orders = $query->get();



        //return collect($orders);
    }*/

	private function getSaleProfitData($start_date, $end_date, $warehouse_id = null,$web_id = null, $traffic_source = null, $note_text = null, $order_status = null)
	{
		try {
			$request_order_status =[0,3];// $order_status == null ? [0, 3] : [];

			$query = ProductOrder::with([
				'order_items.product:id,cost_price,product_type',
				'order_items.product.comboProducts.product:id,cost_price'
			])
				->withFilters($start_date, $end_date, $warehouse_id, $web_id, $traffic_source, $note_text, $order_status)
				->whereNotIn('order_status', $request_order_status)
				->orderBy('id', 'DESC');

			$totals = [
				'total_qty' => 0,
				'total_shipping_charge' => 0,
				'total_sale_cost' => 0,
				'net_grand_total' => 0, // (grand_total - shipping)
				'total_profit' => 0,
			];

			$query->chunk(2000, function ($chunk) use (&$totals) {
				foreach ($chunk as $order) {
					$totals['total_qty'] += $order->total_qty;
					$totals['total_shipping_charge'] += $order->shipping_charge;

					// Logic: Grand Total displayed is (Total - Shipping)
					$net_total = $order->grand_total - $order->shipping_charge;
					$totals['net_grand_total'] += $net_total;

					// Calculate Cost
					$order_total_cost = 0;
					foreach ($order->order_items as $item) {
						if (!$item->product) continue;

						$qty = $item->quantity; // Use quantity from order item

						if ($item->product->product_type != 3) {
							// Normal Product
							$order_total_cost += $item->product->cost_price * $qty;
						} else {
							// Combo Product
							if ($item->product->comboProducts) {
								foreach ($item->product->comboProducts as $combo) {
									if ($combo->product) {
										$order_total_cost += $combo->product->cost_price * $qty;
									}
								}
							}
						}
					}
					$totals['total_sale_cost'] += $order_total_cost;

					// Profit calculation
					$totals['total_profit'] += ($net_total - $order_total_cost);
				}
			});

			return collect([(object)$totals]);

		} catch (\Throwable $e) {
			\Log::error("SaleProfitData Error: " . $e->getMessage());
			return collect();
		}
	}



 public function saleReport(Request $request)
    {
        $warehouse = Warehouse::orderBy('name', 'ASC')->get();
        $per_page = $request->get('per_page', 100);

        // Main query
        $query = ProductOrder::with('order_items', 'warehouse', 'customer', 'user')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->web_id,
                $request->traffic_source,
                $request->note_text,
                $request->order_status
            );

        // Apply POS filter separately
        if ($request->filled('pos_option')) {
            if ((int)$request->pos_option === 1) {
                $query->where('pos', 1);
            } elseif ((int)$request->pos_option === 0) {
                $query->where('pos', '!=', 1);
            }
        }

        $data = $query->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        $total_orders = $data->total();

        // Store filters in session so Excel/PDF downloads can retrieve them
        $request->session()->put('sale_search_data', [
            'start_date'     => $request->start_date ?? '',
            'end_date'       => $request->end_date ?? '',
            'warehouse_id'   => $request->warehouse_id ?? '',
            'order_status'   => $request->order_status ?? '',
            'web_id'         => $request->web_id ?? '',
            'traffic_source' => $request->traffic_source ?? '',
            'note_text'      => $request->note_text ?? '',
            'pos_option'     => $request->pos_option ?? '',
        ]);

        // Report query
        $reportQuery = ProductOrder::withFilters(
            $request->start_date,
            $request->end_date,
            $request->warehouse_id,
            $request->web_id,
            $request->traffic_source,
            $request->note_text,
            $request->order_status
        )->where('order_status','!=',0);

        // Apply POS filter separately
        if ($request->filled('pos_option')) {
            if ((int)$request->pos_option === 1) {
                $reportQuery->where('pos', 1);
            } elseif ((int)$request->pos_option === 0) {
                $reportQuery->where('pos', '!=', 1);
            }
        }

        $reportData = $reportQuery->selectRaw("
            SUM(total_qty) as total_quantity,
            SUM(sub_total) as total_sub_total,
            SUM(order_discount) as total_order_discount,
            SUM(shipping_charge) as total_shipping_charge,
            SUM(grand_total) as total_grand_total,
            SUM(paid) as total_paid_total,
            SUM(CASE WHEN grand_total >= paid THEN grand_total - paid ELSE 0 END) as total_due_total,
            SUM(CASE WHEN grand_total < paid THEN paid - grand_total ELSE 0 END) as total_advance_total
        ")->first();

        return view(
            'admin.pages.reports.sales.sales-report',
            compact(
                'warehouse',
                'data',
                'reportData',
                'total_orders'
            )
        );
    }
    public function salesPdf(Request $request)
    {
        $start_date    = $request->start_date;
        $end_date      = $request->end_date;
        $warehouse_id  = $request->warehouse_id;
        $order_status  = $request->order_status;
        $web_id        = $request->web_id;
        $note_text     = $request->note_text;
        $traffic_source = $request->traffic_source;
        $pos_option    = $request->pos_option;

        if ($order_status == null) {
            $request_order_status = [0, 3];
        } else {
            $request_order_status = [];
        }

        $query = ProductOrder::with('order_items', 'warehouse', 'customer', 'user')
            ->withFilters($start_date, $end_date, $warehouse_id, $web_id, $traffic_source, $note_text, $order_status)
            ->whereNotIn('order_status', $request_order_status);

        // Apply POS filter
        if ($pos_option !== null && $pos_option !== '') {
            if ((int)$pos_option === 1) {
                $query->where('pos', 1);
            } elseif ((int)$pos_option === 0) {
                $query->where('pos', '!=', 1);
            }
        }

        // Use cursor for memory efficiency
        $data = $query->cursor();

        $pdf = PDF::loadView('admin.pages.reports.sales.sales-pdf', ['data' => $data]);
        return $pdf->download('All Sale Report.pdf');
    }

    public function salesExcel(Request $request)
    {
        // Use session filters if available, otherwise fall back to request query params
        $search_data = $request->session()->get('sale_search_data') ?: [
            'start_date'     => $request->start_date ?? '',
            'end_date'       => $request->end_date ?? '',
            'warehouse_id'   => $request->warehouse_id ?? '',
            'order_status'   => $request->order_status ?? '',
            'web_id'         => $request->web_id ?? '',
            'traffic_source' => $request->traffic_source ?? '',
            'note_text'      => $request->note_text ?? '',
            'pos_option'     => $request->pos_option ?? '',
        ];

        if (($search_data['order_status'] ?? null) == null) {
            $request_order_status = [0, 3];
        } else {
            $request_order_status = [];
        }

        $pos_option = $search_data['pos_option'] ?? '';

        return response()->streamDownload(function () use ($search_data, $request_order_status, $pos_option) {
            $query = ProductOrder::with(['order_items.product', 'order_items.product.comboProducts.product', 'warehouse', 'customer', 'user'])
                ->withFilters(
                    $search_data['start_date'],
                    $search_data['end_date'],
                    $search_data['warehouse_id'],
                    $search_data['web_id'],
                    $search_data['traffic_source'],
                    $search_data['note_text'],
                    $search_data['order_status'],
                )
                ->whereNotIn('order_status', $request_order_status);

            // Apply POS filter
            if ($pos_option !== null && $pos_option !== '') {
                if ((int)$pos_option === 1) {
                    $query->where('pos', 1);
                } elseif ((int)$pos_option === 0) {
                    $query->where('pos', '!=', 1);
                }
            }

            $query->orderBy('id', 'DESC');

            // Header
            echo view('admin.pages.reports.sales.sales-excel', ['type' => 'header', 'data' => []])->render();

            $totals = [
                'quantity'             => 0,
                'total_shipping_charge' => 0,
                'total_sale_cost'      => 0,
                'sub_total'            => 0,
                'discount'             => 0,
                'grand_total'          => 0,
                'due'                  => 0,
                'total_profit'         => 0,
                'paid'                 => 0,
                'advance'              => 0,
            ];

            $query->chunk(2000, function ($chunk) use (&$totals) {
                foreach ($chunk as $order) {
                    $order_total_cost = 0;
                    foreach ($order->order_items as $item) {
                        if (!$item->product) continue;
                        $qty = $item->quantity;
                        if ($item->product->product_type != 3) {
                            $order_total_cost += $item->product->cost_price * $qty;
                        } else {
                            if ($item->product->comboProducts) {
                                foreach ($item->product->comboProducts as $combo) {
                                    if ($combo->product) {
                                        $order_total_cost += $combo->product->cost_price * $qty;
                                    }
                                }
                            }
                        }
                    }

                    $order->calculated_cost   = $order_total_cost;
                    $order->calculated_profit = ($order->grand_total - $order->shipping_charge) - $order_total_cost;

                    $totals['quantity']             += $order->total_qty;
                    $totals['total_shipping_charge'] += $order->shipping_charge;
                    $totals['total_sale_cost']       += $order_total_cost;
                    $totals['sub_total']             += $order->order_status == 0 ? 0 : $order->sub_total;
                    $totals['discount']              += $order->order_discount;
                    $totals['grand_total']           += ($order->grand_total - $order->shipping_charge);
                    $totals['due']                   += $order->order_status == 0 ? $order->due : ($order->grand_total - $order->paid);
                    $totals['total_profit']          += $order->calculated_profit;
                    $totals['paid']                  += $order->paid;
                    $totals['advance']               += ($order->paid > $order->grand_total) ? ($order->paid - $order->grand_total) : 0;
                }

                echo view('admin.pages.reports.sales.sales-excel', ['type' => 'rows', 'data' => $chunk])->render();
            });

            // Footer
            echo view('admin.pages.reports.sales.sales-excel', [
                'type'   => 'footer',
                'data'   => [],
                'totals' => $totals,
            ])->render();

        }, 'Sales Report.xls');
    }
	
	public function salesProfitExcel(Request $request)
    {
        $search_data = [
            'start_date' => $request->start_date ?: date('Y-m-d'),
            'end_date' => $request->end_date ?: date('Y-m-d'),
            'warehouse_id' => $request->warehouse_id ?? '',
            'order_status' => $request->order_status ?? '',
            'web_id' => $request->web_id ?? '',
            'traffic_source' => $request->traffic_source ?? '',
            'note_text' => $request->note_text ?? '',
        ];

        if ($search_data['order_status'] == null) {
            $request_order_status = array(0, 3);
        } else {
            $request_order_status = array();
        }

        $applied_filters = [];

        if (!empty($search_data['start_date']) && !empty($search_data['end_date'])) {
            $applied_filters['Date Range'] = date('d M Y', strtotime($search_data['start_date'])) . ' to ' . date('d M Y', strtotime($search_data['end_date']));
        }

        if (!empty($search_data['warehouse_id'])) {
            $wh = Warehouse::find($search_data['warehouse_id']);
            $applied_filters['Warehouse'] = $wh ? ucfirst($wh->name) : 'ID: ' . $search_data['warehouse_id'];
        }

        if (!empty($search_data['web_id'])) {
            $webMap = [
                '1' => 'Savers Pharma',
                '2' => 'Eurasia Supplies',
                '3' => 'Azan Wholesale (API)',
                '4' => 'Savers + Eurasia',
            ];
            $applied_filters['Sub Warehouse'] = $webMap[$search_data['web_id']] ?? $search_data['web_id'];
        }

        if (!empty($search_data['traffic_source'])) {
            $applied_filters['Traffic Source'] = ucfirst($search_data['traffic_source']);
        }

        if (!empty($search_data['note_text'])) {
            $applied_filters['Note'] = $search_data['note_text'];
        }

        if ($search_data['order_status'] !== '' && $search_data['order_status'] !== null) {
            $statusMap = [
                '0' => 'Cancel',
                '1' => 'Pending',
                '2' => 'Confirm',
                '3' => 'Hold',
                '4' => 'Shipped',
                '5' => 'Delivered',
                '6' => 'Partial Delivered',
            ];
            $applied_filters['Sale Type'] = $statusMap[$search_data['order_status']] ?? $search_data['order_status'];
        }

        $query = ProductOrder::with([
            'order_items.product:id,cost_price,product_type',
            'order_items.product.comboProducts.product:id,cost_price',
            'warehouse:id,name',
            'customer:id,name',
            'user:id,name',
            'resellerStore:id,store_name',
        ])
            ->withFilters(
                $search_data['start_date'],
                $search_data['end_date'],
                $search_data['warehouse_id'],
                $search_data['web_id'],
                $search_data['traffic_source'],
                $search_data['note_text'],
                $search_data['order_status']
            )
            ->whereNotIn('order_status', $request_order_status)
            ->orderBy('id', 'DESC');

        $orders = $query->get();

        $totals = [
            'quantity'              => 0,
            'total_shipping_charge' => 0,
            'total_sale_cost'       => 0,
            'grand_total'           => 0,
            'total_profit'          => 0,
        ];

        foreach ($orders as $order) {
            $order_total_cost = 0;
            foreach ($order->order_items as $item) {
                if (!$item->product) continue;
                $qty = $item->quantity;
                if ($item->product->product_type != 3) {
                    $order_total_cost += $item->product->cost_price * $qty;
                } else {
                    if ($item->product->comboProducts) {
                        foreach ($item->product->comboProducts as $combo) {
                            if ($combo->product) {
                                $order_total_cost += $combo->product->cost_price * $qty;
                            }
                        }
                    }
                }
            }

            $order->calculated_cost = $order_total_cost;
            $order->calculated_profit = ($order->grand_total - $order->shipping_charge) - $order_total_cost;

            $totals['quantity']              += $order->total_qty;
            $totals['total_shipping_charge'] += $order->shipping_charge;
            $totals['total_sale_cost']       += $order_total_cost;
            $totals['grand_total']           += ($order->grand_total - $order->shipping_charge);
            $totals['total_profit']          += $order->calculated_profit;
        }

        $fileName = 'Sales-Profit-Report-' . $search_data['start_date'] . '-to-' . $search_data['end_date'] . '.xlsx';
        $exl = Excel::download(new SaleProfitExport($orders, $totals, $applied_filters), $fileName);
        if (ob_get_length()) {
            ob_end_clean();
        }
        return $exl;
    }

    public function getProductReport(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;
        $keyword = $request->keyword;

        $data = ProductOrderItem::with(['order', 'warehouse', 'product' => function ($q) {
            $q->with('productPrices');
        }])
            ->whereHas('order', function ($q) {
                $q->where('order_status', '!=', 0);
            })
            // ->withFilters(
            //     $request->start_date,
            //     $request->end_date,
            //     $request->warehouse_id,
            //     $request->brand_id,
            //     $request->order_status
            // )
            ->orderBy('id', 'DESC')->paginate($per_page)
            ->withQueryString();


        //   return  $total_data = ProductOrder::sum('total_qty');


        $sum_quantity = ProductOrder::where('order_status', '!=', 0)->whereNull('deleted_at')->sum('total_qty') ?? 0;
       

        $total_stock_price = ProductOrder::where('order_status', '!=', 0)->whereNull('deleted_at')->selectRaw('SUM(total_amount - (discount + coupon_discount)) as total_stock_price')->value('total_stock_price');

        // $total_data = [];

        $warehouse = Warehouse::get();

        // $request->session()->put('get_sale_by_product',  $data);


        return view('admin.pages.reports.sales.search-by-product', compact('data', 'sum_quantity', 'warehouse', 'total_stock_price'));
    }
    public function getReportAllProductPdf(Request $request)
    {
        // $data = $request->session()->get('get_sale_by_product');
        $data = ProductOrderItem::with(['order', 'warehouse', 'product' => function ($q) {
            $q->with('productPrices');
        }])->orderBy('id', 'DESC')->get();
        $data = $data->toArray();
        view()->share('data', $data);
        // return $data;

        $pdf = PDF::loadView('admin.pages.reports.sales.getReportAllProductPdf', $data);
        return $pdf->download('Sales Report All Product.pdf');
    }
    public function getReportAllProductExcel(Request $request)
    {
        // $data = $request->session()->get('get_sale_by_product');
        $data = ProductOrderItem::with(['order', 'warehouse', 'product' => function ($q) {
            $q->with('productPrices');
        }])->orderBy('id', 'DESC')->get();

        $exl = Excel::download(new AllProductReportExport($data), 'Sale All Report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function getReportByProduct(Request $request)
    {
        if ($request->ajax()) {
            $product_id = $request->product_id;
            $data = ProductOrderItem::with(['order'=>function($q){
                $q->where('order_status', '!=', 0);
            }, 'warehouse', 'product' => function ($q) {
                $q->with(['productPrices', 'comboProducts' => function ($q) {
                    $q->with(['product' => function ($q) {
                        $q->with('brand', 'productPrices');
                    }]);
                }]);
            }])
                ->whereHas('order', function ($q) use ($request) {
                    $q->where('order_status', '!=', 0);
                    $q->withFilters(
                        $request->start_date,
                        $request->end_date,
                        $request->warehouse_id,
                        null,
                        null,
                        null,
                        $request->order_status
                    );
                })
                ->when($request->brand_id, function($q) use ($request){
                     $q->where('brand_id', $request->brand_id);
                })
                ->where('product_id', $request->product_id)->get();

            // return $data;


            $request->session()->put('get_sale_by_single_product',  $data);
            $warehouse = Warehouse::get();

            // $total_data = ProductOrder::get();

            $view = view('admin.pages.reports.sales.report-by-product', compact('data', 'product_id', 'warehouse',))->render();
            return response()->json(['html' => $view]);
        }
    }
    public function getReportByProductPdf(Request $request)
    {
        $data = $request->session()->get('get_sale_by_single_product');
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.sales.getReportByProductPdf', $data);
        return $pdf->download('Sales Report By Product.pdf');
    }

    public function getReportByProductExcel(Request $request)
    {
        $data = $request->session()->get('get_sale_by_single_product');

        $exl = Excel::download(new SalesReportProductExport($data), 'Sales Report By Product.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function getItem(Request $request)
    {
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $brands = Brand::orderBy('brand_name', 'ASC')->get();
        $per_page = \Request::get('per_page') ?: 100;
        $keyword = $request->keyword;
        // $data = ProductOrderItem::with(['order', 'warehouse', 'product'])->orderBy('id', 'DESC')
        // ->withFilters(
        // $request->start_date,
        // $request->end_date,
        // $request->warehouse_id,
        // $request->brand_id,
        // $request->status,
        // )->paginate($per_page)
        // ->withQueryString();
        $data = ProductOrderItem::with(['order', 'warehouse', 'product'])
            ->whereHas('order', function ($query) {
                $query->where('order_status', '!=', 0);
            })
            ->orderBy('id', 'DESC')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->brand_id,
                $request->status,
            )
            ->paginate($per_page)
            ->withQueryString();

        $search_data = [
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'warehouse_id' => $request->warehouse_id,
            'brand_id' => $request->brand_id,
            'status' => $request->status,
        ];
        $request->session()->put('sales_item_search_data', $search_data);
        return view('admin.pages.reports.sales.item-create', compact('warehouses', 'data', 'brands'));
    }

    public function itemExcel(Request $request)
    {
        $search_data = $request->session()->get('sales_item_search_data');

        $data = ProductOrderItem::with(['order', 'warehouse', 'product'])->orderBy('id', 'DESC')
            ->withFilters(
                $search_data['start_date'],
                $search_data['end_date'],
                $search_data['warehouse_id'],
                $search_data['brand_id'],
                $search_data['status'],
            )->get();

        $exl = Excel::download(new SalesItemExport($data), 'Sales-Item Report.xlsx');
        ob_end_clean();
        return $exl;
    }
	public function downloadSaleProfitExcel(Request $request)
	{
		$filters = [
			'start_date' => $request->start_date,
			'end_date'   => $request->end_date,
			'warehouse_id' => $request->warehouse_id,
			'order_status' => $request->order_status,
		];

		return (new SaleProfitExport($filters))
				->download("sale-profit-{$request->start_date}-to-{$request->end_date}.xlsx");
	}
    public function itemPdf(Request $request)
    {
        $search_data = $request->session()->get('sales_item_search_data');

        $data = ProductOrderItem::with(['order', 'warehouse', 'product'])->orderBy('id', 'DESC')
            ->withFilters(
                $search_data['start_date'],
                $search_data['end_date'],
                $search_data['warehouse_id'],
                $search_data['brand_id'],
                $search_data['status'],
            )->get();

        $data = $data->toArray();

        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.sales.item-pdf', $data);
        return $pdf->download('Sales Item Report.pdf');
    }
}
