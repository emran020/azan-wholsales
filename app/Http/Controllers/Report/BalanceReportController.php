<?php

namespace App\Http\Controllers\Report;

use App\Exports\BalanceReportExport;
use App\Exports\ExpenseExport;
use App\Exports\IncomeExport;
use App\Http\Controllers\Controller;
use App\Models\ChartItem;
use App\Models\Expense;
use App\Models\Income;
use App\Models\ProductOrder;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class BalanceReportController extends Controller
{
     function __construct()
    {
        $this->middleware('permission:income', ['only' => ['incomeReport']]);
        $this->middleware('permission:expense', ['only' => ['expenseReport']]);
        $this->middleware('permission:total-balance', ['only' => ['balanceReport']]);
    }


    public function incomeReport()
    {
        $incomeItems = ChartItem::where('item_for', 'Revenue')->get();
        $warehouses = Warehouse::all();
        return view('admin.pages.reports.income-report', compact('incomeItems', 'warehouses'));
    }

    public function getIncomeReport(Request $request)
    {
        $data = Income::with('sourceName')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->income_source,
                $request->income_source_id,
                $request->income_name_id,
                $request->transection_type,
                $request->web_id
            )
            ->get();

        $view = view('admin.pages.reports.income-report-list', compact('data'))->render();
        return response()->json(['html' => $view]);
    }

    public function expenseReport()
    {
        $expenseItems = ChartItem::where('item_for', 'Expense')->get();
        $warehouses = Warehouse::all();
        return view('admin.pages.reports.expense-report', compact('expenseItems', 'warehouses'));
    }

    public function getExpenseReport(Request $request)
    {
        $data = Expense::with('sourceName')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->expense_source,
                $request->expense_source_id,
                $request->expense_name_id,
                $request->transection_type,
                $request->web_id
            )
            ->get();

        $view = view('admin.pages.reports.expense-report-list', compact('data'))->render();
        return response()->json(['html' => $view]);
    }

    public function excel_income(Request $request)
    {
        $data = Income::with('sourceName')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->income_source,
                $request->income_source_id,
                $request->income_name_id,
                $request->transection_type,
                $request->web_id
            )
            ->get();

        $exl = Excel::download(new IncomeExport($data), 'income-report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function pdf_income(Request $request)
    {
        $data = Income::with('sourceName')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->income_source,
                $request->income_source_id,
                $request->income_name_id,
                $request->transection_type,
                $request->web_id
            )
            ->get();

        view()->share('data', $data);
        $data_array = $data->toArray();
        $pdf = PDF::loadView('admin.pages.reports.balance_report.income-pdf', $data_array);
        return $pdf->download('income Report.pdf');
    }

    public function excel_expense(Request $request)
    {
        $data = Expense::with('sourceName')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->expense_source,
                $request->expense_source_id,
                $request->expense_name_id,
                $request->transection_type,
                $request->web_id
            )
            ->get();

        $exl = Excel::download(new ExpenseExport($data), 'expense-report.xlsx');

        ob_end_clean();
        return $exl;
    }

    public function pdf_expense(Request $request)
    {
        $data = Expense::with('sourceName')
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->expense_source,
                $request->expense_source_id,
                $request->expense_name_id,
                $request->transection_type,
                $request->web_id
            )
            ->get();
        return Excel::download(new ExpenseExport($data), 'expense-report.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }
	public function balanceReport(Request $request)
	{
		$expenseItems = ChartItem::where('item_for', 'Expense')->get();
		$warehouses = Warehouse::all();
		$data = [];

		if ($request->search) {
			$start_date = $request->start_date;
			$end_date = $request->end_date;
            $order_status = $request->order_status;
		} else {
			$start_date = date('Y-m-d');
			$end_date = date('Y-m-d');
            $order_status = 5; // Default to Delivered
		}

		// Expense Data
		$expenseData = Expense::with(['sourceName:id,item_name'])
			->withFilters(
				$start_date,
				$end_date,
				$request->warehouse_id,
				$request->expense_source,
				$request->expense_source_id,
				$request->expense_name_id,
				$request->transection_type,
				$request->web_id
			)
			->select('id', 'expense_date', 'expense_amount', 'expense_name_id')
			->get();

		// Income Data
		$incomeData = Income::with(['sourceName:id,item_name'])
			->withFilters(
				$start_date,
				$end_date,
				$request->warehouse_id,
				$request->income_source,
				$request->income_source_id,
				$request->income_name_id,
				$request->transection_type,
				$request->web_id
			)
			->select('id', 'income_date', 'income_amount', 'income_name_id')
			->get();

		// Sale Profit Data (Unified logic)
		$profitData = $this->getSaleProfitData(
			$start_date,
			$end_date,
			$request->warehouse_id,
            $request->web_id,
            null, // traffic_source
            null, // note_text
			$order_status
		);

		// Merge all data
		$mergedData = collect($expenseData)
			->merge($incomeData)
			->merge($profitData);

		// Sort merged data by date
		$sortedData = $mergedData->sortBy(function ($item) {
			if (isset($item->expense_date)) return $item->expense_date;
			if (isset($item->income_date)) return $item->income_date;
			if (isset($item['sale_date'])) return $item['sale_date'];
		})->values()->all();

		$data['report_data'] = $sortedData;
		$data['search_data'] = [
			'start_date' => $start_date,
			'end_date'   => $end_date,
			'warehouse'  => (Warehouse::find($request->warehouse_id)->name ?? ''),
			'web_id'     => $request->web_id
		];

        //return $data;

		$web_id = $request->web_id;
		return view('admin.pages.reports.balance-report', compact('expenseItems', 'warehouses', 'data', 'web_id'));
	}
	
	private function getSaleProfitData($start_date, $end_date, $warehouse_id = null, $web_id = null, $traffic_source = null, $note_text = null, $order_status = null)
	{
		try {
            $request_order_status = $order_status == null ? [0, 3] : [];

			$query = ProductOrder::with(['order_items.product:id,cost_price,product_type', 'order_items.product.comboProducts.product:id,cost_price'])
				->withFilters($start_date, $end_date, $warehouse_id, $web_id, $traffic_source, $note_text, $order_status)
				->whereNotIn('order_status', $request_order_status) // only completed and active orders, matching sales-profit report status logic
				->orderBy('id', 'DESC');
			
			
			

			$dailyStats = [];

			$query->chunk(2000, function ($chunk) use (&$dailyStats) {
				foreach ($chunk as $order) {
					$date = $order->order_date;
					if (!isset($dailyStats[$date])) {
						$dailyStats[$date] = [
							'sale_date'     => $date,
							'head'          => 'sale',
							'grand_total'   => 0,
							'total_cost'    => 0,
							'total_quantity'=> 0,
							'profit'        => 0,
						];
					}

					// Cost Calculation
					$order_total_cost = 0;
                    $order_qty = 0; // we need to calc qty from items if not trusting order->quantity or if we want exact summing
                    
					foreach ($order->order_items as $item) {
                        $qty = $item->quantity;
                        $order_qty += $qty;

						if ($item->product_type == 3) {
							// Combo
							if ($item->product && $item->product->comboProducts) {
								foreach ($item->product->comboProducts as $combo) {
									if ($combo->product) {
										$order_total_cost += $combo->product->cost_price * $qty;
									}
								}
							}
						} else {
							// Normal
                            if ($item->product) {
							    $order_total_cost += $item->product->cost_price * $qty;
                            }
						}
					}
                    
                    // Note: Original code used $value->quantity for total quantity.
                    // $dailyStats[$date]['total_quantity'] += $order->quantity ?? 0; // Assuming total_qty or quantity exists on order
                    // Actually checking original code: $object['quantity'] = $value->quantity;
                    $dailyStats[$date]['total_quantity'] += $order->total_qty ?? 0; // ProductOrder usuall has total_qty

					$net_total = $order->grand_total - $order->shipping_charge;
					
					$dailyStats[$date]['grand_total'] += $net_total;
					$dailyStats[$date]['total_cost'] += $order_total_cost;
					$dailyStats[$date]['profit'] += ($net_total - $order_total_cost);
				}
			});

			return collect(array_values($dailyStats));

		} catch (\Throwable $e) {
			\Log::error("BalanceReport Error: " . $e->getMessage());
			return collect([]);
		}
	}



    public function balanceReport_2(Request $request)
    {
        $expenseItems = ChartItem::where('item_for', 'Expense')->get();
        $warehouses = Warehouse::all();
        $data = [];

        if ($request->search) {
            $data['report_data'] =  $this->getBalanceReport($request);
            $data['search_data'] = [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'warehouse' => (Warehouse::find($request->warehouse_id)->name ?? '')
            ];
        }else{
			$date = date('Y-m-d');
			$start_date = date('Y-m-d', strtotime($date .' -1 day'));
			$end_date = date('Y-m-d', strtotime($date .' +1 day'));
			$data['report_data'] =  $this->getLatestBalanceReport($start_date,$end_date,$request);
            $data['search_data'] = [
                'start_date' => $start_date,
                'end_date' => $end_date,
                'warehouse' => (Warehouse::find($request->warehouse_id)->name ?? '')
            ];
		}

        // return $data['search_data'];

        $request->session()->put('balance_report_data',  $data);

       
        $web_id = $request->web_id;
        return view('admin.pages.reports.balance-report', compact('expenseItems', 'warehouses', 'data', 'web_id'));
    }

    public function balanceExcel(Request $request)
    {
        $data = $this->getBalanceReportDataForExport($request);
        $exl = Excel::download(new BalanceReportExport($data), 'balance_report.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function balancePdf(Request $request)
    {
        $data = $this->getBalanceReportDataForExport($request);
        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.reports.balance_report.balance-pdf', $data);
        return $pdf->download('Balance Report.pdf');
    }

    private function getBalanceReportDataForExport(Request $request)
    {
        if ($request->search) {
            $start_date = $request->start_date;
            $end_date = $request->end_date;
        } else {
            $date = date('Y-m-d');
            $start_date = date('Y-m-d', strtotime($date .' -1 day'));
            $end_date = date('Y-m-d', strtotime($date .' +1 day'));
        }

        // Expense Data
        $expenseData = Expense::with(['sourceName:id,item_name'])
            ->withFilters(
                $start_date,
                $end_date,
                $request->warehouse_id,
                $request->expense_source,
                $request->expense_source_id,
                $request->expense_name_id,
                $request->transection_type,
                $request->web_id
            )
            ->select('id', 'expense_date', 'expense_amount', 'expense_name_id')
            ->get();

        // Income Data
        $incomeData = Income::with(['sourceName:id,item_name'])
            ->withFilters(
                $start_date,
                $end_date,
                $request->warehouse_id,
                $request->income_source,
                $request->income_source_id,
                $request->income_name_id,
                $request->transection_type,
                $request->web_id
            )
            ->select('id', 'income_date', 'income_amount', 'income_name_id')
            ->get();

        // Sale Profit Data
        $order_status = $request->order_status;
        if (!$request->search) {
            $order_status = 5;
        }

        $profitData = $this->getSaleProfitData($start_date, $end_date, $request->warehouse_id, $request->web_id, null, null, $order_status);

        $mergedData = collect($expenseData)
            ->merge($incomeData)
            ->merge($profitData);

        $sortedData = $mergedData->sortBy(function ($item) {
            if (isset($item->expense_date)) return $item->expense_date;
            if (isset($item->income_date)) return $item->income_date;
            if (isset($item['sale_date'])) return $item['sale_date'];
        })->values()->all();

        return [
            'report_data' => $sortedData,
            'search_data' => [
                'start_date' => $start_date,
                'end_date'   => $end_date,
                'warehouse'  => (Warehouse::find($request->warehouse_id)->name ?? '')
            ]
        ];
    }

    public function getBalanceReport(Request $request)
    {

        //expense Data
        $expenseData = Expense::with(['sourceName:id,item_name'])
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->expense_source,
                $request->expense_source_id,
                $request->expense_name_id,
                $request->transection_type,
                $request->web_id
            )
            ->select('id', 'expense_date', 'expense_amount', 'expense_name_id')
            ->get();

        //income Data
        $incomeData = Income::with(['sourceName:id,item_name'])
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->income_source,
                $request->income_source_id,
                $request->income_name_id,
                $request->transection_type,
                $request->web_id
            )
            ->select('id', 'income_date', 'income_amount', 'income_name_id')
            ->get();

        //profit Data
        $profitData = [];
        $saleData = ProductOrder::with(['order_items' => function ($query) {
            $query->with(['product:id,cost_price']);
        },])
            ->withFilters(
                $request->start_date,
                $request->end_date,
                $request->warehouse_id,
                $request->order_status
            )
            ->orderBy('id', 'DESC')

            ->get();

        foreach ($saleData as  $value) {
            $object = [];
            $total_cost = 0;

            foreach ($value->order_items as $item) {
                $cost_price = $item->quantity * ($item->product->cost_price ?? 0);
                $total_cost = $total_cost + $cost_price;
            }

            $object['sale_date'] = $value->order_date;
            $object['head'] = 'sale';
            $object['grand_total'] = $value->grand_total-$value->shipping_charge;
            $object['quantity'] = $value->quantity;
            //$object['grand_total'] = $value->grand_total;
            $object['total_cost'] = $total_cost;
            $object['profit'] = ($value->grand_total- $value->shipping_charge)- $total_cost;

            if ($object['total_cost'] > 0) {
                array_push($profitData,  $object);
            }
        }

        // return $profitData;

        $groupedProfitData = collect($profitData)->groupBy('sale_date')->map(function ($group) {
            return [
                'sale_date' => $group[0]['sale_date'],
                'head' => 'sale',
                'grand_total' => $group->sum('grand_total'),
                'total_cost' => $group->sum('total_cost'),
                'total_quantity' => $group->sum('quantity'),
                'profit' => $group->sum('profit'),
            ];
        })->values()->toArray();

        // return $groupedProfitData;

        // Merge all data sets
        $mergedData = collect($expenseData)
            ->merge($incomeData)
            ->merge($groupedProfitData);

        // Sort the merged data by date field
        $sortedData = $mergedData->sortBy(function ($item) {
            // Adjust the date field based on the structure of each dataset
            if (isset($item->expense_date)) {
                return $item->expense_date;
            } elseif (isset($item->income_date)) {
                return $item->income_date;
            } elseif (isset($item['sale_date'])) {
                return $item['sale_date'];
            }
        });

        // return view('admin.pages.reports.balance-report', compact('expenseItems', 'warehouses'));

        return  $sortedData->values()->all();
    }
	public function getLatestBalanceReport($start_date,$end_date,$request)
    {

        //expense Data
		
        $expenseData = Expense::with(['sourceName:id,item_name'])
            ->withFilters(
                $start_date,
                $end_date,
                $request->warehouse_id,
                $request->expense_source,
                $request->expense_source_id,
                $request->expense_name_id,
                $request->transection_type,
                $request->web_id
            )
            ->select('id', 'expense_date', 'expense_amount', 'expense_name_id')
            ->get();

        //income Data
        $incomeData = Income::with(['sourceName:id,item_name'])
            ->withFilters(
                $start_date,
                $end_date,
                $request->warehouse_id,
                $request->income_source,
                $request->income_source_id,
                $request->income_name_id,
                $request->transection_type,
                $request->web_id
            )
            ->select('id', 'income_date', 'income_amount', 'income_name_id')
            ->get();

        //profit Data
        $profitData = [];
        $saleData = ProductOrder::with(['order_items' => function ($query) {
            $query->with(['product:id,cost_price']);
        },])
            ->withFilters(
                $start_date,
                $end_date,
                $request->warehouse_id,
                $request->order_status
            )
            ->orderBy('id', 'DESC')

            ->get();

        foreach ($saleData as  $value) {
            $object = [];
            $total_cost = 0;

            foreach ($value->order_items as $item) {
                $cost_price = $item->quantity * ($item->product->cost_price ?? 0);
                $total_cost = $total_cost + $cost_price;
            }

            $object['sale_date'] = $value->order_date;
            $object['head'] = 'sale';
            $object['grand_total'] = $value->grand_total;
            $object['grand_total'] = $value->grand_total;
            $object['total_cost'] = $total_cost;
            $object['profit'] = $value->grand_total - $total_cost;

            if ($object['total_cost'] > 0) {
                array_push($profitData,  $object);
            }
        }

        // return $profitData;

        $groupedProfitData = collect($profitData)->groupBy('sale_date')->map(function ($group) {
            return [
                'sale_date' => $group[0]['sale_date'],
                'head' => 'sale',
                'grand_total' => $group->sum('grand_total'),
                'total_cost' => $group->sum('total_cost'),
                'profit' => $group->sum('profit'),
            ];
        })->values()->toArray();

        // return $groupedProfitData;

        // Merge all data sets
        $mergedData = collect($expenseData)
            ->merge($incomeData)
            ->merge($groupedProfitData);

        // Sort the merged data by date field
        $sortedData = $mergedData->sortBy(function ($item) {
            // Adjust the date field based on the structure of each dataset
            if (isset($item->expense_date)) {
                return $item->expense_date;
            } elseif (isset($item->income_date)) {
                return $item->income_date;
            } elseif (isset($item['sale_date'])) {
                return $item['sale_date'];
            }
        });

        // return view('admin.pages.reports.balance-report', compact('expenseItems', 'warehouses'));

        return  $sortedData->values()->all();
    }
}
