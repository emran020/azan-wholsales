<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\Purchase;
use App\Models\Quotation;
use App\Models\Supplier;
use App\Models\Transfer;
use App\Models\Warehouse;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
	public function dashboard()
	{
		$isSuperAdmin = \Auth::user()->hasRole('SuperAdmin');

		// Basic counts for KPI cards (Cached for 5 mins)
		$kpi = \Illuminate\Support\Facades\Cache::remember('dashboard_kpi', 300, function() {
			return [
				'total_sales' => ProductOrder::whereNotIn('order_status', [0, 3])->sum('grand_total'),
				'total_purchases' => Purchase::sum('total_amount'),
				'total_customers' => Customer::count(),
				'pending_orders' => ProductOrder::where('order_status', 1)->count()
			];
		});

		// Only load heavy list data if superadmin, else empty collections to avoid view errors
		if ($isSuperAdmin) {
			$sales = ProductOrder::with('customer:id,name')->orderBy('id', 'DESC')->take(10)->get();
			$purchases = Purchase::with('supplier:id,name')->orderBy('id', 'DESC')->take(10)->get();
			$transfers = Transfer::with('warehouse:id,name', 'toWarehouse:id,name')->orderBy('id', 'DESC')->take(10)->get();
			$customers = Customer::orderBy('id', 'DESC')->take(10)->get();
			$suppliers = Supplier::orderBy('id', 'DESC')->take(10)->get();
		} else {
			$sales = collect();
			$purchases = collect();
			$transfers = collect();
			$customers = collect();
			$suppliers = collect();
		}

		$warehouses = Warehouse::orderBy('id', 'DESC')->where('status', 1)->get();

		// Create an array to store the previous 12 months
		$currentDate = Carbon::now();
		$lastMonthStart = $currentDate->copy()->subMonth()->startOfMonth();
		$lastMonthEnd = $currentDate->copy()->subMonth()->endOfMonth();

		$currentMonthStart = $currentDate->copy()->startOfMonth();
		$currentMonthEnd = $currentDate->copy()->endOfMonth();
		$start = Carbon::now()->startOfMonth()->subMonths(11);

		$previousMonths = [];
		for ($i = 0; $i < 12; $i++) {
			$previousMonths[] = $start->copy()->addMonths($i)->format('M-Y');
		}

		// Cache charts data for 30 minutes
		$chartData = \Illuminate\Support\Facades\Cache::remember('dashboard_charts', 1800, function() use ($start, $currentMonthEnd, $previousMonths) {
			$salesRaw = ProductOrder::selectRaw('SUM(grand_total-shipping_charge) as total, DATE_FORMAT(order_date, "%b-%Y") as month_year')
				->whereBetween('order_date', [$start, $currentMonthEnd])
				->wherenull('deleted_at')
				->whereNotIn('order_status', [0, 3])
				->groupBy('month_year')
				->pluck('total', 'month_year')
				->toArray();

			$monthlySaleSum = array_map(function ($month) use ($salesRaw) {
				return isset($salesRaw[$month]) ? (float)$salesRaw[$month] : 0;
			}, $previousMonths);

			$purchaseRaw = Purchase::selectRaw('SUM(total_amount) as total, DATE_FORMAT(purchase_date, "%b-%Y") as month_year')
				->whereBetween('purchase_date', [$start, $currentMonthEnd])
				->wherenull('deleted_at')
				->groupBy('month_year')
				->pluck('total', 'month_year')
				->toArray();

			$monthlyPurchaseSum = array_map(function ($month) use ($purchaseRaw) {
				return isset($purchaseRaw[$month]) ? (float)$purchaseRaw[$month] : 0;
			}, $previousMonths);

			return compact('monthlySaleSum', 'monthlyPurchaseSum');
		});

		$monthlySaleSum = $chartData['monthlySaleSum'];
		$monthlyPurchaseSum = $chartData['monthlyPurchaseSum'];

		// Cache best selling products for 30 minutes
		$topProductsData = \Illuminate\Support\Facades\Cache::remember('dashboard_top_products', 1800, function() use ($lastMonthStart, $lastMonthEnd, $currentMonthStart, $currentMonthEnd) {
			$lastMonthTopProducts = ProductOrderItem::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
				->wherenull('deleted_at')
				->groupBy('product_id', 'product_name', 'product_sku')
				->select('product_name', 'product_sku', \DB::raw('SUM(quantity) as order_count'))
				->orderByDesc('order_count')
				->take(10)
				->get();

			$lastMonthTopSellingProducts = [];
			foreach ($lastMonthTopProducts as $value) {
				$lastMonthTopSellingProducts[] = [
					$value->product_name . '<br>(' . $value->product_sku . ')',
					intval($value->order_count)
				];
			}

			$thisMonthTopProducts = ProductOrderItem::whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
				->wherenull('deleted_at')
				->groupBy('product_id', 'product_name', 'product_sku')
				->select('product_name', 'product_sku', \DB::raw('SUM(quantity) as order_count'))
				->orderByDesc('order_count')
				->take(10)
				->get();

			$thisMonthTopSellingProducts = [];
			foreach ($thisMonthTopProducts as $value) {
				$thisMonthTopSellingProducts[] = [
					$value->product_name . '<br>(' . $value->product_sku . ')',
					intval($value->order_count)
				];
			}

			return compact('lastMonthTopSellingProducts', 'thisMonthTopSellingProducts');
		});

		$lastMonthTopSellingProducts = $topProductsData['lastMonthTopSellingProducts'];
		$thisMonthTopSellingProducts = $topProductsData['thisMonthTopSellingProducts'];

		return view('admin.pages.dashboard', compact(
			'kpi',
			'warehouses',
			'sales',
			'purchases',
			'transfers',
			'customers',
			'suppliers',
			'previousMonths',
			'monthlySaleSum',
			'monthlyPurchaseSum',
			'lastMonthTopSellingProducts',
			'thisMonthTopSellingProducts',
			'isSuperAdmin'
		));
	}

	public function bestSellingProducts(Request $request)
	{
		$warehouse_id = $request->warehouse_id;
		$type = $request->type;
		$currentDate = Carbon::now();

		if ($type == 'last_month') {
			$startDate = $currentDate->copy()->subMonth()->startOfMonth();
			$endDate = $currentDate->copy()->subMonth()->endOfMonth();
		} else {
			$startDate = $currentDate->copy()->startOfMonth();
			$endDate = $currentDate->copy()->endOfMonth();
		}

		$query = ProductOrderItem::join('product_orders', 'product_order_items.product_order_id', '=', 'product_orders.id')
			->whereBetween('product_order_items.created_at', [$startDate, $endDate])
			->wherenull('product_order_items.deleted_at');

		if ($warehouse_id) {
			$query->where('product_orders.warehouse_id', $warehouse_id);
		}

		$topProducts = $query->groupBy('product_order_items.product_id')
			->select('product_order_items.product_name', 'product_order_items.product_sku', \DB::raw('SUM(product_order_items.quantity) as order_count'))
			->orderByDesc('order_count')
			->take(10)
			->get();

		$topSellingProducts = [];
		foreach ($topProducts as $value) {
			$data = [
				$value->product_name . '<br>(' . $value->product_sku . ')',
				intval($value->order_count)
			];
			array_push($topSellingProducts, $data);
		}

		return response()->json($topSellingProducts);
	}

	function solution($s)
	{
		$total_number = strlen($s);
		$new_letter_array = array($s);
		$n = 0;
		for ($i = 0; $i <= $total_number; $i++) {
			if ($i % 2 == 0) {
				$arr[$i] = $new_letter_array[$i];
			} else {
				$n = $total_number - $i;
				$arr[$i] = $new_letter_array[$n];
			}
			if ($i >= $n) {
				exit;
			}
		}
		print_r($arr);
		//echo implode(" ",$arr);
	}
}
