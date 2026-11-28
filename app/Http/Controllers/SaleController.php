<?php

namespace App\Http\Controllers;

use App\Exports\SalesDetailsExport;
use App\Exports\SaleSearchReportExport;
use App\Models\Area;
use App\Models\ComboProduct;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\CustomerPayment;
use App\Models\CustomerRefund;
use App\Models\District;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductPrice;
use App\Models\ProductReturn;
use App\Models\Quotation;
use App\Models\TaxRate;
use App\Models\Warehouse;
use App\Models\Coupon;
use App\Models\PacketSize;
use App\Models\RecordLock;
use App\Models\Reseller;
use App\Services\RecordLockService;
use App\Models\ResellerStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Traits\ImageUpload;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class SaleController extends Controller
{
    use ImageUpload;
    function __construct()
    {
        $this->middleware('permission:sales-list|sales-create|sales-edit|sales-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:sales-create', ['only' => ['create', 'store', 'salesAdd']]);
        $this->middleware('permission:sales-edit', ['only' => ['edit', 'update', 'salesAdd']]);
        $this->middleware('permission:sales-delete', ['only' => ['destroy']]);
    }

    public function toggleResellerPaymentPermission($id)
    {
        $order = ProductOrder::findOrFail($id);
        $order->reselller_payment_permission = !$order->reselller_payment_permission;
        $order->save();

        return redirect()->back()->with('success', 'Reseller Payment Permission updated successfully.');
    }

    public function index(Request $request)
    {
        $warehouses = Warehouse::where('deleted_at', null)->get();
        $resellers = Reseller::with('resellerStores')->where('status',1)->whereNull('deleted_at')->get();
        $resellerstore = ResellerStore::where('status',1)->whereNull('deleted_at')->get();
        $per_page = \Request::get('per_page') ?: 20;
        $keyword = $request->keyword;
        $orders = ProductOrder::query()
            ->select('product_orders.*')
            ->selectRaw("
                    CASE
                        WHEN NOT EXISTS (
                            SELECT 1
                            FROM transfers
                            WHERE transfers.order_id = product_orders.id
                        )
                        THEN NULL
                        WHEN EXISTS (
                            SELECT 1
                            FROM transfers
                            WHERE transfers.order_id = product_orders.id
                            AND (
                                transfers.adjustment_status != 'completed'
                                AND transfers.online_transfer != 3
                            )
                        )
                        THEN 'pending'
                        WHEN NOT EXISTS (
                            SELECT 1
                            FROM transfers
                            WHERE transfers.order_id = product_orders.id
                            AND (
                                transfers.adjustment_status != 'completed'
                                AND transfers.online_transfer != 3
                            )
                        )
                        THEN 'completed'
                        ELSE NULL
                    END as transfer_status
                ")
            ->with([
                'order_items',
                'user',
                'billing_area',
                'product_returns',
                'customer_payments',
                'customer' => function ($query) {
                    $query->with('customer_address');
                }
            ])
            ->orderBy('id', 'desc')
            ->WithSaleFilters($keyword)
            ->paginate($per_page)
            ->appends($request->except('updated_id'));

        $orderIds = $orders->pluck('id');
        $locks = RecordLock::where('lockable_type', ProductOrder::class)
            ->whereIn('lockable_id', $orderIds)
            ->get()
            ->keyBy('lockable_id');

        return view('admin.pages.sales.index', compact('orders', 'warehouses', 'resellers', 'resellerstore', 'per_page', 'keyword', 'locks'));
    }

    public function getDataByWarehouse(Request $request, $warehouse_id)
    {
        $warehouses = Warehouse::where('deleted_at', null)->get();
        $resellers = Reseller::with('resellerStores')->where('status',1)->whereNull('deleted_at')->get();
        $resellerstore = ResellerStore::where('status',1)->whereNull('deleted_at')->get();
        $per_page = \Request::get('per_page') ?: 20;
        $keyword = $request->keyword;
        $orders = ProductOrder::query()
            ->select('product_orders.*')
            ->selectRaw("
                    CASE
                        WHEN NOT EXISTS (
                            SELECT 1
                            FROM transfers
                            WHERE transfers.order_id = product_orders.id
                        )
                        THEN NULL
                        WHEN EXISTS (
                            SELECT 1
                            FROM transfers
                            WHERE transfers.order_id = product_orders.id
                            AND (
                                transfers.adjustment_status != 'completed'
                                AND transfers.online_transfer != 3
                            )
                        )
                        THEN 'pending'
                        WHEN NOT EXISTS (
                            SELECT 1
                            FROM transfers
                            WHERE transfers.order_id = product_orders.id
                            AND (
                                transfers.adjustment_status != 'completed'
                                AND transfers.online_transfer != 3
                            )
                        )
                        THEN 'completed'
                        ELSE NULL
                    END as transfer_status
                ")
            ->with([
                'order_items',
                'user',
                'billing_area',
                'product_returns',
                'customer_payments',
                'customer' => function ($query) {
                    $query->with('customer_address');
                }
            ])
            ->where('warehouse_id', $warehouse_id)
            ->where('reseller_id', null)
            ->orderBy('id', 'desc')
            ->WithSaleFilters($keyword)
            ->paginate($per_page)
            ->appends($request->except('updated_id'));
        $orderIds = $orders->pluck('id');
        $locks = RecordLock::where('lockable_type', ProductOrder::class)
            ->whereIn('lockable_id', $orderIds)
            ->get()
            ->keyBy('lockable_id');

        return view('admin.pages.sales.index', compact('orders', 'warehouses', 'resellers', 'resellerstore', 'per_page', 'keyword', 'locks'));
    }

    public function getDataByReseller(Request $request, $reseller_id)
    {
        $warehouses = Warehouse::where('deleted_at', null)->get();
        $resellers = Reseller::where('status',1)->where('deleted_at', null)->get();
        $resellerstore = ResellerStore::where('status',1)->whereNull('deleted_at')->get();
        $per_page = \Request::get('per_page') ?: 20;
        $keyword = $request->keyword;
        $orders = ProductOrder::query()
            ->select('product_orders.*')
            ->selectRaw("
                    CASE
                        WHEN NOT EXISTS (
                            SELECT 1
                            FROM transfers
                            WHERE transfers.order_id = product_orders.id
                        )
                        THEN NULL
                        WHEN EXISTS (
                            SELECT 1
                            FROM transfers
                            WHERE transfers.order_id = product_orders.id
                            AND (
                                transfers.adjustment_status != 'completed'
                                AND transfers.online_transfer != 3
                            )
                        )
                        THEN 'pending'
                        WHEN NOT EXISTS (
                            SELECT 1
                            FROM transfers
                            WHERE transfers.order_id = product_orders.id
                            AND (
                                transfers.adjustment_status != 'completed'
                                AND transfers.online_transfer != 3
                            )
                        )
                        THEN 'completed'
                        ELSE NULL
                    END as transfer_status
                ")
            ->with(['order_items', 'user', 'product_returns', 'customer_payments', 'customer' => function ($query) {
                $query->with('customer_address');
            }])
            ->where('reseller_id', $reseller_id)
            ->WithSaleFilters($keyword)
            ->orderBy('id', 'desc')
            ->paginate($per_page)
            ->appends($request->except('updated_id'));

        $orderIds = $orders->pluck('id');
        $locks = RecordLock::where('lockable_type', ProductOrder::class)
            ->whereIn('lockable_id', $orderIds)
            ->get()
            ->keyBy('lockable_id');

        return view('admin.pages.sales.index', compact('orders', 'warehouses', 'resellers', 'resellerstore', 'per_page', 'keyword', 'locks'));
    }

    public function create()
    {
        $billers = Auth::user();
        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();
        // $customers = Customer::orderBy('name', 'ASC')->get();
        $products = Product::orderBy('name', 'ASC')->get();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $districts = District::orderBy('district_name', 'ASC')->get();
        $packetsize = PacketSize::orderBy('id', 'ASC')->get();
        return view('admin.pages.sales.add', compact('billers', 'warehouses', 'products', 'taxes', 'districts', 'packetsize'));
    }


    // add sale by quotation  and quotation item table
    public function add_sale_by_quotation(Request $request, $id)
    {
        $billers = Auth::user();
        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();

        $quotation_details = Quotation::with('quotation_items', 'warehouse')->findOrFail($id);

        $customers = $quotation_details->customer_id
            ? Customer::where('id', $quotation_details->customer_id)->select('id', 'name', 'phone')->get()
            : Customer::select('id', 'name', 'phone')->orderBy('name', 'ASC')->limit(50)->get();

        $products = collect();

        if (Session::has('cart_product_list')) {
            $request->session()->forget('cart_product_list');
        }
        if (Session::has('order_warehouse_customer')) {
            $request->session()->forget('order_warehouse_customer');
        }

        $order_warehouse_customers = [
            "warehouse_id" => $quotation_details->warehouse_id,
            "customer_id"  => $quotation_details->customer_id,
        ];
        $request->session()->put('order_warehouse_customer', $order_warehouse_customers);

        $cart_product_list = [];
        if ($quotation_details->quotation_items) {
            foreach ($quotation_details->quotation_items as $item) {
                $warehouseId = $item->warehouse_id ?: $quotation_details->warehouse_id;
                $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                    ->where('products.id', $item->product_id)
                    ->where('product_prices.warehouse_id', $warehouseId)
                    ->first();

                $cart_product_list[] = [
                    "product_id"         => $item->product_id,
                    "warehouse_id"       => $warehouseId,
                    "brand_id"           => $item->brand_id,
                    "product_size_id"    => $item->product_size_id,
                    "product_color_id"   => $item->product_color_id,
                    "name"               => $item->product_name,
                    "sku"                => $item->product_sku,
                    "product_type"       => $item->product_type,
                    "cost_price"         => $item->cost_price,
                    "unit_price"         => $item->unit_price,
                    "price"              => $item->unit_price,
                    "last_cost_price"    => $product_details?->last_cost_price ?? 0,
                    "adminsaleing_price" => 0,
                    "sale_price"         => $item->price,
                    "unit_discount"      => $item->unit_price,
                    "offer_price"        => $product_details?->offer_price ?: 0,
                    "available_quantity" => $product_details?->quantity ?: 0,
                    "quantity"           => $product_details?->quantity ?: 0,
                    "sale_quantity"      => $item->quantity,
                    "sale_quantity_main" => $item->quantity,
                    "tax_rate"           => $item->tax_rate,
                    "offer_start_date"   => $product_details?->offer_start_date,
                    "offer_end_date"     => $product_details?->offer_end_date,
                    "customer_id"        => $quotation_details->customer_id,
                ];
            }
        }
        $request->session()->put('cart_product_list', $cart_product_list);

        return view('admin.pages.sales.add_sale_by_quotation', compact('quotation_details', 'billers', 'warehouses', 'customers', 'products', 'taxes'));
    }
    public function qutationStore(Request $request)
    {
        //return $request->all();
        DB::beginTransaction();
        try {
            $total_qty = $request->quantity1;
            $taxes_value = $request->taxes_value ? $request->taxes_value : 0;
            $shipping = $request->shipping_charge ? $request->shipping_charge : 0;
            $total = $request->sub_total_amount + $taxes_value + $shipping;
            $order_discount = $request->order_discount ? $request->order_discount : 0;
            $grand_total = $total - $order_discount;

            $customer_id = $request->customer_id;
            $customer = Customer::findOrFail($customer_id);
            $customer_details = CustomerAddress::where('customer_id', $customer_id)->first();

            if (Session::has('cart_product_list')) {
                $products = Session::get('cart_product_list');
                $product_items = [];

                foreach ($products as $product) {
                    if (
                        !empty($product['offer_price'])
                        && !empty($product['offer_start_date'])
                        && !empty($product['offer_end_date'])
                        && now()->between($product['offer_start_date'], $product['offer_end_date'])
                    ) {
                        $sales_price = $product['offer_price'];
                    } elseif (!empty($product['adminsaleing_price']) && $product['adminsaleing_price'] > 0) {
                        $sales_price = $product['adminsaleing_price'];
                    } else {
                        $sales_price = $product['sale_price'];
                    }

                    if ($product['sale_quantity'] == '') {
                        $quantity = 1;
                    } else {
                        $quantity = $product['sale_quantity'];
                    }

                    $product_items[] = [
                        'product_id' => $product['product_id'],
                        'warehouse_id' => intval($product['warehouse_id']),
                        'customer_id' => $request->customer_id,
                        'brand_id' => $product['brand_id'],
                        'product_name' => $product['name'],
                        'product_sku' => $product['sku'],
                        'cost_price' => $product['cost_price'],
                        'product_size_id' => $product['product_size_id'],
                        'product_color_id' => $product['product_color_id'],
                        'unit_price' => $product['unit_price'],
                        'price' => $sales_price,
                        'quantity' => $quantity,
                        'sale_quantity' => $quantity,
                        'total_amount' => $sales_price * $quantity,
                        'product_type' => $product['product_type'],
                        'reseller_package_type' => $request->reseller_package_type,
                        'reseller_package_price' => $request->reseller_package_price,
                    ];
                }

                $product_order = [
                    'customer_id' => $request->customer_id,
                    'biller_id' => Auth::user()->id,
                    'warehouse_id' => $request->warehouse_id,
                    'web_id' => $request->web_id,
                    'division_id' => $customer_details->division_id ?? null,
                    'district_id' => $customer_details->district_id ?? null,
                    'area_id' => $customer_details->area_id ?? null,
                    'billing_division_id' => $customer_details->division_id ?? null,
                    'billing_district_id' => $customer_details->district_id ?? null,
                    'billing_area_id' => $customer_details->area_id ?? null,
                    'customer_type' => 'register',
                    'name' => $customer->name,
                    'phone' => $customer->phone,
                    'email' => $customer->email,
                    'address' => $customer_details->address ?? null,
                    'company' => 'ABCD',
                    'billing_name' => $customer_details->name ?? null,
                    'billing_phone' => $customer_details->phone ?? null,
                    'billing_email' => $customer_details->email ?? null,
                    'billing_address' => $customer_details->address ?? null,
                    'billing_company' => 'ABCD',
                    'tax_rate_id' => $request->taxes_id,
                    'taxes_value' => $request->taxes_value,
                    'reference_no' => $request->reference_no,
                    'total_qty' => $total_qty,
                    'total_amount' => $request->sub_total_amount,
                    'shipping_charge' => $shipping,
                    'sub_total' => $total,
                    'discount' => $order_discount,
                    'grand_total' => $grand_total,
                    'paid' => $request->paid ? $request->paid : 0,
                    'due' => $request->due,
                    'order_status' => $request->order_status,
                    'payment_term' => $request->payment_term,
                    'payment_status' => $request->payment_status,
                    'order_date' => $request->order_date,
                    'sale_note' => $request->sale_note,
                    'staff_note' => $request->staff_note,
                    'reseller_package_type' => $request->reseller_package_type,
                    'reseller_package_price' => $request->reseller_package_price,
                ];

                $checkQty = 1;
                $sku_list = "";
                foreach ($product_items as $item) {
                    $result = ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])->first();

                    if ($item['quantity'] > $result->quantity) {
                        $checkQty = 0;
                        $sku_list .= $item['product_sku'] . ",";
                    }
                }

                if ($checkQty == 1) {
                    $created_order = ProductOrder::create($product_order);
                    $created_order->order_items()->createMany($product_items);

                    $extrastr = $created_order->id;
                    if (strlen($created_order->id) < 6) {
                        $extrastr = substr('000000', 0, floor(6 - strlen($created_order->id)));
                    }
                    $ordId = 'ORD-' . date('Ymd', strtotime($request->order_date)) . '-' . $extrastr . $created_order->id;

                    if ($request->paid > 0) {
                        CustomerPayment::create([
                            'customer_id' => $request->customer_id,
                            'sales_id' => $created_order->id,
                            'amount' => $request->paid,
                            'paid_by' => $request->payment_term,
                            'note' => "This payment for Order <strong> $ordId </strong>",
                            'date' => now(),
                            'status' => 1,
                        ]);
                    }

                    foreach ($product_items as $item) {
                        $product = Product::find($item['product_id']);

                        if ($item['product_type'] == 3) {
                            $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                            foreach ($combo_products as $combo_item_data) {
                                ProductPrice::where('product_id', $combo_item_data['product_id'])
                                    ->where('warehouse_id', $item['warehouse_id'])
                                    ->decrement('quantity', $item['quantity']);
                            }
                        } else {
                            ProductPrice::where('product_id', $item['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->decrement('quantity', $item['quantity']);

                            $productPrice = ProductPrice::where('product_id', $item['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])->first();
                        }
                    }

                    $request->session()->forget('cart_product_list');
                    $request->session()->forget('order_warehouse_customer');

                    DB::commit();

                    return redirect()->route('admin.sales.index')
                        ->with('success', 'Sale Completed Successfully');
                } else {
                    DB::rollBack();
                    return redirect()->route('admin.sales.add')->with("error", "sku $sku_list Out of Stock recently");
                }
            } else {
                DB::rollBack();
                return redirect()->back()->with('error', 'Please add minimum one items');
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong' . $e->getMessage());
        }
    }
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $total_qty = $request->quantity1;
            $taxes_value = $request->taxes_value ? $request->taxes_value : 0;
            $shipping = $request->shipping_charge ? $request->shipping_charge : 0;
            $total = $request->sub_total_amount + $taxes_value + $shipping;
            $order_discount = $request->order_discount ? $request->order_discount : 0;
            $grand_total = $total - $order_discount;

            $customer_id = $request->customer_id;
            $customer = Customer::findOrFail($customer_id);
            $customer_details = CustomerAddress::where('customer_id', $customer_id)->first();

            if (Session::has('cart_product_list')) {
                $products = Session::get('cart_product_list');
                $product_items = [];

                foreach ($products as $product) {
                    if (
                        !empty($product['offer_price'])
                        && !empty($product['offer_start_date'])
                        && !empty($product['offer_end_date'])
                        && now()->between($product['offer_start_date'], $product['offer_end_date'])
                    ) {
                        $sales_price = $product['offer_price'];
                    } elseif (!empty($product['adminsaleing_price']) && $product['adminsaleing_price'] > 0) {
                        $sales_price = $product['adminsaleing_price'];
                    } else {
                        $sales_price = $product['sale_price'];
                    }

                    if ($product['sale_quantity'] == '') {
                        $quantity = 1;
                    } else {
                        $quantity = $product['sale_quantity'];
                    }

                    $product_items[] = [
                        'product_id' => $product['product_id'],
                        'warehouse_id' => intval($product['warehouse_id']),
                        'customer_id' => $request->customer_id,
                        'brand_id' => $product['brand_id'],
                        'product_name' => $product['name'],
                        'product_sku' => $product['sku'],
                        'cost_price' => $product['cost_price'],
                        'product_size_id' => $product['product_size_id'],
                        'product_color_id' => $product['product_color_id'],
                        'unit_price' => $product['unit_price'],
                        'price' => $sales_price,
                        'quantity' => $quantity,
                        'sale_quantity' => $quantity,
                        'total_amount' => $sales_price * $quantity,
                        'product_type' => $product['product_type'],
                        'reseller_package_type' => $request->reseller_package_type,
                        'reseller_package_price' => $request->reseller_package_price,
                    ];
                }

                $product_order = [
                    'customer_id' => $request->customer_id,
                    'biller_id' => Auth::user()->id,
                    'warehouse_id' => $request->warehouse_id,
                    'web_id' => $request->web_id,
                    'division_id' => $customer_details->division_id ?? null,
                    'district_id' => $customer_details->district_id ?? null,
                    'area_id' => $customer_details->area_id ?? null,
                    'billing_division_id' => $customer_details->division_id ?? null,
                    'billing_district_id' => $customer_details->district_id ?? null,
                    'billing_area_id' => $customer_details->area_id ?? null,
                    'customer_type' => 'register',
                    'name' => $customer->name,
                    'phone' => $customer->phone,
                    'email' => $customer->email,
                    'address' => $customer_details->address ?? null,
                    'company' => 'ABCD',
                    'billing_name' => $customer_details->name ?? null,
                    'billing_phone' => $customer_details->phone ?? null,
                    'billing_email' => $customer_details->email ?? null,
                    'billing_address' => $customer_details->address ?? null,
                    'billing_company' => 'ABCD',
                    'tax_rate_id' => $request->taxes_id,
                    'taxes_value' => $request->taxes_value,
                    'reference_no' => $request->reference_no,
                    'total_qty' => $total_qty,
                    'total_amount' => $request->sub_total_amount,
                    'shipping_charge' => $shipping,
                    'sub_total' => $total,
                    'discount' => $order_discount,
                    'grand_total' => $grand_total,
                    'paid' => $request->paid ? $request->paid : 0,
                    'due' => $request->due,
                    'order_status' => $request->order_status,
                    'payment_term' => $request->payment_term,
                    'payment_status' => $request->payment_status,
                    'order_date' => $request->order_date,
                    'sale_note' => $request->sale_note,
                    'staff_note' => $request->staff_note,
                    'reseller_package_type' => $request->reseller_package_type,
                    'reseller_package_price' => $request->reseller_package_price,
                ];

                $checkQty = 1;
                $sku_list = "";
                foreach ($product_items as $item) {
                    $result = ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])->first();

                    if ($item['quantity'] > $result->quantity) {
                        $checkQty = 0;
                        $sku_list .= $item['product_sku'] . ",";
                    }
                }

                if ($checkQty == 1) {
                    $created_order = ProductOrder::create($product_order);
                    $created_order->order_items()->createMany($product_items);

                    $extrastr = $created_order->id;
                    if (strlen($created_order->id) < 6) {
                        $extrastr = substr('000000', 0, floor(6 - strlen($created_order->id)));
                    }
                    $ordId = 'ORD-' . date('Ymd', strtotime($request->order_date)) . '-' . $extrastr . $created_order->id;

                    if ($request->paid > 0) {
                        CustomerPayment::create([
                            'customer_id' => $request->customer_id,
                            'sales_id' => $created_order->id,
                            'amount' => $request->paid,
                            'paid_by' => $request->payment_term,
                            'note' => "This payment for Order <strong> $ordId </strong>",
                            'date' => now(),
                            'status' => 1,
                        ]);
                    }

                    foreach ($product_items as $item) {
                        $product = Product::find($item['product_id']);

                        if ($item['product_type'] == 3) {
                            $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                            foreach ($combo_products as $combo_item_data) {
                                ProductPrice::where('product_id', $combo_item_data['product_id'])
                                    ->where('warehouse_id', $item['warehouse_id'])
                                    ->decrement('quantity', $item['quantity']);
                            }
                        } else {
                            ProductPrice::where('product_id', $item['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->decrement('quantity', $item['quantity']);
                        }
                    }

                    $request->session()->forget('cart_product_list');
                    $request->session()->forget('order_warehouse_customer');

                    DB::commit();

                    return redirect()->route('admin.sales.index')
                        ->with('success', 'Sale Completed Successfully');
                } else {
                    DB::rollBack();
                    return redirect()->route('admin.sales.add')->with("error", "sku $sku_list Out of Stock recently");
                }
            } else {
                DB::rollBack();
                return redirect()->back()->with('error', 'Please add minimum one items');
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $order_detail = ProductOrder::with(['customer', 'user', 'order_items' => function ($query) {
            $query->orderBy('id', 'DESC');
        }, 'area', 'district', 'warehouse', 'files'])->findOrFail($id);

        $sales_return = ProductReturn::with(['customer', 'user', 'warehouse', 'product_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('order_id', $id)->get();

        $customer_refunds = CustomerRefund::with(['creator', 'return'])
            ->where('order_id', $id)
            ->where('status', 1)
            ->orderBy('id', 'ASC')
            ->get();

        $total_refunded = (float) $customer_refunds->sum('customer_refund_amount');

        if ($order_detail->order_items->isEmpty()) {
            return back()->with('info', 'Order Item Not Found !!!');
        } else {
            return view('admin.pages.sales.details', compact('order_detail', 'sales_return', 'customer_refunds', 'total_refunded'));
        }
    }

    public function sales_modal(Request $request, $id)
    {
        $page = $request->page;
        $keyword = $request->keyword;
        $per_page_filter = $request->per_page;
        $shop_filter = $request->shop_filter;
        $warehouse_id_filter = $request->warehouse_id_filter;
        $reseller_id_filter = $request->reseller_id_filter;
        $result = ProductOrder::query()
            ->select('product_orders.*')
            ->selectRaw("
                    CASE
                        WHEN NOT EXISTS (
                            SELECT 1
                            FROM transfers
                            WHERE transfers.order_id = product_orders.id
                        )
                        THEN NULL
                        WHEN EXISTS (
                            SELECT 1
                            FROM transfers
                            WHERE transfers.order_id = product_orders.id
                            AND (
                                transfers.adjustment_status != 'completed'
                                AND transfers.online_transfer != 3
                            )
                        )
                        THEN 'pending'
                        WHEN NOT EXISTS (
                            SELECT 1
                            FROM transfers
                            WHERE transfers.order_id = product_orders.id
                            AND (
                                transfers.adjustment_status != 'completed'
                                AND transfers.online_transfer != 3
                            )
                        )
                        THEN 'completed'
                        ELSE NULL
                    END as transfer_status
                ")->with(['order_items' => function ($query) {
                $query->orderBy('id', 'DESC');
            }, 'user', 'area', 'district', 'warehouse', 'customer','reseller','resellerStore', 'resellerStoreAddress', 'files'])
            ->findOrFail($request->id);

        $deletedProduct = ProductOrder::with(['order_items' => function ($query) {
            $query->orderBy('id', 'DESC');
            $query->onlyTrashed();
        }])->findOrFail($request->id);

        $sales_return = ProductReturn::with(['customer', 'user', 'warehouse', 'product_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('order_id', $request->id)->get();

        $customer_refunds = CustomerRefund::with(['creator', 'return'])
            ->where('order_id', $request->id)
            ->where('status', 1)
            ->orderBy('id', 'ASC')
            ->get();

        $total_refunded = (float) $customer_refunds->sum('customer_refund_amount');

        $view = view('admin.pages.sales.show-modal', compact('result', 'sales_return', 'customer_refunds', 'total_refunded', 'page', 'keyword', 'per_page_filter', 'shop_filter', 'warehouse_id_filter', 'reseller_id_filter', 'deletedProduct'))->render();
        return response()->json(['html' => $view]);
    }

    //last edit file
    // public function edit(Request $request, $id)
    // {
    //     $product_orders = ProductOrder::with('order_items', 'warehouse')->where('id', $id)->first();
    //     $taxes = TaxRate::orderBy('name', 'ASC')->get();
    //     $district = District::orderBy('id', 'ASC')->get();
    //     $order_district_id = ProductOrder::where('id', $id)->pluck('district_id')->first();
    //     $order_district_area = Area::where('district_id', $order_district_id)->orderBy('name', 'ASC')->get();

    //     if (Session::has('update_cart_product_list')) {
    //         $request->session()->forget('update_cart_product_list');
    //     }


    //     foreach ($product_orders->order_items as  $item) {
    //         $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
    //             ->where('products.id', $item->product_id)
    //             ->where('product_prices.warehouse_id', $item->warehouse_id)->first();

    //         $update_cart_product_list[] = array(
    //             "product_id" => $item->product_id,
    //             "warehouse_id" => $item->warehouse_id,
    //             "brand_id" => $item->brand_id,
    //             "product_size_id" => $item->product_size_id,
    //             "product_color_id" => $item->product_color_id,
    //             "name" => $item->product_name,
    //             "sku" => $item->product_sku,
    //             "product_type" => $item->product_type,

    //             "cost_price" => $item->cost_price,
    //             "price" => $item->unit_price,
    //             "last_cost_price" => $item->last_cost_price,
    //             "sale_price" => $item->price,
    //             "customer_price" => $item->customer_price ?? 0,
    //             "customer_total_amount" => $item->customer_total_amount ?? 0,
    //             "unit_discount" =>  $item->unit_discount,
    //             "offer_price" => $product_details->offer_price ? $product_details->offer_price : 0,

    //             "available_quantity" => $product_details->quantity,
    //             "quantity" => $item->quantity,
    //             "sale_quantity" => $item->sale_quantity,

    //             "tax_rate" => $item->tax_rate,
    //             "offer_start_date" => $item->offer_start_date,
    //             "offer_end_date" => $item->offer_end_date,

    //             "customer_id" => $product_orders->customer_id,
    //         );

    //        // return $update_cart_product_list;

    //         $request->session()->put('update_cart_product_list', $update_cart_product_list);
    //     }
    //     // return session()->get('update_cart_product_list');

    //     return view('admin.pages.sales.edit', compact('product_orders', 'taxes', 'district', 'order_district_area'));
    // }


    public function edit(Request $request, $id, RecordLockService $lockService)
    {
        $order = ProductOrder::findOrFail($id);

        $lockResult = $lockService->acquire($order, auth()->id(), auth()->user()->name);
        if (!$lockResult['acquired']) {
            return redirect()->back()->with('error', "This Sales Order is currently being edited by {$lockResult['locked_by']}. Please try again later.");
        }

        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $web_id = $request->web_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $sale_price = $request->sale_price;
        $type = $request->type;

        $product_orders = $order->load(['order_items' => function ($query) {
            $query->orderBy('id', 'DESC');
        }, 'user', 'area', 'district', 'warehouse', 'customer']);
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $district = District::orderBy('id', 'ASC')->get();
        $packetsize = PacketSize::orderBy('id', 'ASC')->get();

        $order_district_id = ProductOrder::where('id', $id)->pluck('district_id')->first();
        $order_district_area = Area::where('district_id', $order_district_id)->orderBy('name', 'ASC')->get();

        // Clear the session if it exists
        if (Session::has('update_cart_product_list')) {
            $request->session()->forget('update_cart_product_list');
        }

        $is_web_2 = ($web_id == 2);
        $update_cart_product_list = [];

        foreach ($product_orders->order_items as $item) {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $item->product_id)
                ->where('product_prices.warehouse_id', $item->warehouse_id)
                ->first();

            // Skip if product details are not found
            if (!$product_details) {
                continue;
            }


            // Check if the product is newly added
            $is_new_product = !$request->session()->has('update_cart_product_list') ||
                !collect($request->session()->get('update_cart_product_list'))->contains('product_id', $item->product_id);

            // Set sale_price to 0 for new products when warehouse_id is 2 or 3
            if ($is_new_product && ($warehouse_id == 2 || $warehouse_id == 3)) {
                $sales_price = 0;
            } else {
                // Use the existing sale_price for old products
                $sales_price = $type == 3 ? $sale_price : ($is_web_2 ? $product_details->offer_price_2 : $product_details->offer_price);
            }

            // Calculate sub_total
            $sub_total = $sales_price * $item->quantity;

            $customer_price = $item->customer_price ?? ($product_details->customer_price ?? $sales_price);
            $customer_total_amount = $item->customer_total_amount ?? 0;
            // Add the product to the update_cart_product_list array
            $update_cart_product_list[] = [
                "product_id" => $item->product_id,
                "warehouse_id" => $item->warehouse_id,
                "brand_id" => $item->brand_id,
                "product_size_id" => $item->product_size_id,
                "product_color_id" => $item->product_color_id,
                "name" => $item->product_name,
                "sku" => $item->product_sku,
                "product_type" => $item->product_type,
                "cost_price" => $item->cost_price,
                "price" => $item->unit_price,
                //"price_2" => $item->price,
                "last_cost_price" => $product_details->last_cost_price,
                "sale_price" => $item->price,
                "customer_price" => $customer_price,
                "customer_total_amount" => $customer_total_amount,
                "unit_discount" => $item->unit_discount,
                "offer_price" => $is_web_2 ? $product_details->offer_price_2 : $product_details->offer_price,
                "available_quantity" => $product_details->quantity,
                "quantity" => $item->quantity,
                "sale_quantity" => $item->sale_quantity,
                "tax_rate" => $item->tax_rate,
                "offer_start_date" => $item->offer_start_date,
                "offer_end_date" => $item->offer_end_date,
                "customer_id" => $product_orders->customer_id,
                "sub_total" => $sub_total, // Set sub_total
                'reseller_package_type' => $request->reseller_package_type,
                'reseller_package_price' => $product_orders->reseller_package_price,
            ];

            // return $update_cart_product_list;
        }

        // Update the session with the new cart product list
        $request->session()->put('update_cart_product_list', $update_cart_product_list);

        $page = $request->page;
        $keyword = $request->keyword;
        $shop = $request->shop;
        $warehouse_id_filter = $request->warehouse_id;
        $reseller_id_filter = $request->reseller_id;

        return view('admin.pages.sales.edit', compact('product_orders', 'taxes', 'district', 'order_district_area', 'packetsize', 'page', 'keyword', 'shop', 'warehouse_id_filter', 'reseller_id_filter'));
    }

    public function editDetails(Request $request, $id)
    {
        $product_orders = ProductOrder::with('order_items', 'warehouse')->where('id', $id)->first();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $district = District::orderBy('id', 'ASC')->get();
        $order_district_id = ProductOrder::where('id', $id)->pluck('district_id')->first();
        $order_district_area = Area::where('district_id', $order_district_id)->orderBy('name', 'ASC')->get();

        if (Session::has('update_cart_product_list')) {
            $request->session()->forget('update_cart_product_list');
        }


        foreach ($product_orders->order_items as  $item) {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $item->product_id)
                ->where('product_prices.warehouse_id', $item->warehouse_id)->first();

            $update_cart_product_list[] = array(
                "product_id" => $item->product_id,
                "warehouse_id" => $item->warehouse_id,
                "brand_id" => $item->brand_id,
                "product_size_id" => $item->product_size_id,
                "product_color_id" => $item->product_color_id,
                "name" => $item->product_name,
                "sku" => $item->product_sku,
                "product_type" => $item->product_type,

                "cost_price" => $item->cost_price,
                "price" => $item->unit_price,
                "sale_price" => $item->price,
                "unit_discount" =>  $item->unit_discount,
                "offer_price" => $product_details->offer_price ? $product_details->offer_price : 0,
                "last_cost_price" => $product_details->last_cost_price,

                "available_quantity" => $product_details->quantity,
                "quantity" => $item->quantity,
                "sale_quantity" => $item->sale_quantity,

                "tax_rate" => $item->tax_rate,
                "offer_start_date" => $item->offer_start_date,
                "offer_end_date" => $item->offer_end_date,

                "customer_id" => $product_orders->customer_id,
            );

            $request->session()->put('update_cart_product_list', $update_cart_product_list);
        }
        // return session()->get('update_cart_product_list');

        return view('admin.pages.sales.edit_sale_details', compact('product_orders', 'taxes', 'district', 'order_district_area'));
    }

    public function editDetails2(Request $request, $id)
    {
        $product_orders = ProductOrder::with('order_items', 'warehouse')->where('id', $id)->first();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $district = District::orderBy('id', 'ASC')->get();
        $order_district_id = ProductOrder::where('id', $id)->pluck('district_id')->first();
        $order_district_area = Area::where('district_id', $order_district_id)->orderBy('name', 'ASC')->get();

        if (Session::has('update_cart_product_list')) {
            $request->session()->forget('update_cart_product_list');
        }


        foreach ($product_orders->order_items as  $item) {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $item->product_id)
                ->where('product_prices.warehouse_id', $item->warehouse_id)->first();

            $update_cart_product_list[] = array(
                "product_id" => $item->product_id,
                "warehouse_id" => $item->warehouse_id,
                "brand_id" => $item->brand_id,
                "product_size_id" => $item->product_size_id,
                "product_color_id" => $item->product_color_id,
                "name" => $item->product_name,
                "sku" => $item->product_sku,
                "product_type" => $item->product_type,

                "cost_price" => $item->cost_price,
                "price" => $item->unit_price,
                "sale_price" => $item->price,
                "unit_discount" =>  $item->unit_discount,
                "offer_price" => $product_details->offer_price ? $product_details->offer_price : 0,

                "available_quantity" => $product_details->quantity,
                "quantity" => $item->quantity,
                "sale_quantity" => $item->sale_quantity,

                "tax_rate" => $item->tax_rate,
                "offer_start_date" => $item->offer_start_date,
                "offer_end_date" => $item->offer_end_date,

                "customer_id" => $product_orders->customer_id,
            );

            $request->session()->put('update_cart_product_list', $update_cart_product_list);
        }
        // return session()->get('update_cart_product_list');

        return view('admin.pages.sales.edit_sale_details', compact('product_orders', 'taxes', 'district', 'order_district_area'));
    }

    /*public function update_search_product_details(Request $request)
	{
		// Extract inputs from the request
		$product_id = $request->id;
		$warehouse_id = $request->warehouse_id;
		$web_id = $request->web_id ?? 'nai';
		$sale_quantity = $request->sale_quantity;
		$customer_id = $request->customer_id;
		$sale_price = $request->sale_price;
		$type = $request->type;

		// Validate inputs
		if (!$product_id || !$warehouse_id || !$sale_quantity || !$sale_price) {
			return response()->json([
				'msg' => 'Invalid input parameters. Please ensure all required fields are provided.',
				'data' => null,
			], 400); // HTTP 400 Bad Request
		}

		// Fetch product details based on type
		if ($type == 3) {
			$product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
				->where('products.id', $product_id)
				->where('product_prices.deleted_at', null)
				->where('product_prices.warehouse_id', $warehouse_id)
				->first();
		} else {
			$product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
				->where('products.id', $product_id)
				->where('product_prices.deleted_at', null)
				->where('product_prices.warehouse_id', $warehouse_id)
				->where('product_prices.quantity', '>', 0)
				->first();
		}

		// Check if product details exist
		if (!$product_details) {
			return response()->json([
				'msg' => 'Product not found in the specified warehouse or insufficient stock.',
				'data' => null,
			], 404); // HTTP 404 Not Found
		}

		// Retrieve session cart list
		$cart_list = $request->session()->get('update_cart_product_list', []);

		if ($web_id == 2) {
			// Case when $web_id is 2
			if (!$cart_list) {
				$offer_price = 0;
				if (
					strtotime($product_details->offer_start_date_2) <= strtotime(date('Y-m-d')) &&
					strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))
				) {
					$offer_price = $product_details->offer_price_2;
					$sale_price = $product_details->offer_price_2;
				} else {
					$sale_price = $product_details->price_2;
				}

				$sale_price = $sale_price ?: ($product_details->price - $offer_price);

				$update_cart_product_list = [
					[
						"product_id" => $product_details->product_id,
						"warehouse_id" => $warehouse_id,
						"sale_quantity" => $sale_quantity,
						"sale_price" => $sale_price,
						"customer_id" => $customer_id,
					]
				];

				$request->session()->put('update_cart_product_list', $update_cart_product_list);
			}
		} else {
			// Case when $web_id is NOT 2
			$offer_price = 0;
			if($warehouse_id==3){
				$sale_price = $sale_price;
			}else{
				if (
				strtotime($product_details->offer_start_date) <= strtotime(date('Y-m-d')) &&
				strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))
				) {
					$offer_price = $product_details->offer_price;
					$sale_price = $product_details->offer_price;
				} else {
					$sale_price = $product_details->price;
				}
				$sale_price = $sale_price ?: ($product_details->price - $offer_price);
			}




			$update_cart_product_list = [
				[
					"product_id" => $product_details->product_id,
					"warehouse_id" => $warehouse_id,
					"sale_quantity" => $sale_quantity,
					"sale_price" => $sale_price,
					"customer_id" => $customer_id,
				]
			];

			$request->session()->put('update_cart_product_list', $update_cart_product_list);
		}

		// Return success response
		return response()->json([
			'msg' => 'Product details successfully updated.',
			'data' => $request->session()->get('update_cart_product_list'),
		], 200); // HTTP 200 OK
	}*/




    // public function update_search_product_details(Request $request)
    // {
    //     $product_id = $request->id;
    //     $warehouse_id = $request->warehouse_id;
    //     $web_id = $request->web_id ?? 'nai';
    //     $sale_quantity = $request->sale_quantity;
    //     $customer_id = $request->customer_id;
    //     $sale_price = $request->sale_price;
    //     $customer_price = $request->customer_price;
    //     $type = $request->type;

    //     if ($type == 3) {
    //         $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
    //             ->where('products.id', $product_id)
    //             ->where('product_prices.warehouse_id', $warehouse_id)->first();
    //     } else {
    //         $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
    //             ->where('products.id', $product_id)
    //             ->where('product_prices.deleted_at', null)
    //             ->where('product_prices.warehouse_id', $warehouse_id)->first();
    //     }

    //     if ($product_details) {
    //         $cart_list = $request->session()->get('update_cart_product_list');

    //         // Calculate subtotal based on sale_price and quantity

    //         // $subtotal = $sale_price * $sale_quantity;

    //         // Get existing customer price if product already in cart
    //         $existing_customer_price = null;
    //         $existing_customer_total_amount = null;
    //         if ($cart_list) {
    //             foreach ($cart_list as $item) {
    //                 if ($item['product_id'] == $product_id && $item['warehouse_id'] == $warehouse_id) {
    //                     $existing_customer_price = $item['customer_price'] ?? null;
    //                     $existing_customer_total_amount = $item['customer_total_amount'] ?? null;
    //                     break;
    //                 }
    //             }
    //         }

    //         if ($web_id == 2) {
    //             if (!$cart_list) {
    //                 if (strtotime($product_details->offer_start_date_2) <= strtotime(date('Y-m-d')) &&
    //                     strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
    //                     $offer_price = $product_details->offer_price_2;
    //                     $sale_price = $product_details->offer_price_2;
    //                     $customer_price = $product_details->customer_price ?? $sale_price;
    //                 } else {
    //                     $offer_price = 0;
    //                     $customer_price = $product_details->customer_price ?? $product_details->price_2;
    //                     $sale_price = $product_details->price_2;
    //                 }

    //                 $sale_price = $sale_price ? $sale_price : $product_details->price - $offer_price;

    //                 $update_cart_product_list[] = [
    //                     "product_id" => $product_details->id, // Changed from product_id to id
    //                     "warehouse_id" => $product_details->warehouse_id,
    //                     "brand_id" => $product_details->brand_id,
    //                     "product_size_id" => $product_details->product_size_id,
    //                     "product_color_id" => $product_details->product_color_id,
    //                     "name" => $product_details->name,
    //                     "sku" => $product_details->sku,
    //                     "product_type" => $product_details->product_type,
    //                     "cost_price" => $product_details->cost_price,
    //                     "last_cost_price" => $product_details->last_cost_price ?? 0,
    //                     "price" => $product_details->price_2,
    //                     "offer_price" => $offer_price,
    //                     "sale_price" => $sale_price,
    //                     "customer_price" => $customer_price,
    //                     "customer_total_amount" => $customer_price * $sale_quantity,
    //                     "unit_discount" => $product_details->price_2 - $offer_price,
    //                     "available_quantity" => $product_details->quantity,
    //                     "quantity" => $sale_quantity,
    //                     "sale_quantity" => $sale_quantity,
    //                     "tax_rate" => $product_details->tax_rate,
    //                     "offer_start_date" => $product_details->offer_start_date_2,
    //                     "offer_end_date" => $product_details->offer_end_date_2,
    //                     "customer_id" => $customer_id,
    //                     "subtotal" => $sale_price * $sale_quantity, // Ensure subtotal is calculated
    //                 ];
    //                 $request->session()->put('update_cart_product_list', $update_cart_product_list);
    //             } else {
    //                 // $product_has = false;
    //                 // $update_cart_product_list = [];

    //                 $cart_product_list_pp = Session::get('update_cart_product_list');
    //                 $product_has = 0;

    //                 foreach ($cart_list as $key => $value) {
    //                     if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {
    //                         if ($type == 1) {
    //                             $sale_quantity = $value['quantity'] + $sale_quantity;
    //                         } else {
    //                             $sale_quantity = $sale_quantity;
    //                         }

    //                         if ($type == 3) {
    //                             $sale_quantity = $request->sale_quantity;
    //                             $sale_price = $sale_price;
    //                         }

    //                         if ($type != 3) {
    //                             if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
    //                                 $sale_price = $product_details->tier_price_three;
    //                             } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
    //                                 $sale_price = $product_details->tier_price_two;
    //                             } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
    //                                 $sale_price = $product_details->tier_price_one;
    //                             } elseif ($product_details->offer_price_2 > 0) {
    //                                 if ($type == 2) {
    //                                     $sale_price = $sale_price;
    //                                 } else {
    //                                     if (strtotime($product_details->offer_start_date_2) <= strtotime(date('Y-m-d')) &&
    //                                         strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
    //                                         $offer_price = $product_details->offer_price_2;
    //                                     } else {
    //                                         $offer_price = $product_details->price_2;
    //                                     }
    //                                     $sale_price = $offer_price;
    //                                 }
    //                             } else {
    //                                 $sale_price = $product_details->price_2;
    //                             }
    //                         }

    //                         $update_cart_product_list[] = [
    //                             "product_id" => $product_details->id, // Changed from product_id to id
    //                             "warehouse_id" => $product_details->warehouse_id,
    //                             "brand_id" => $product_details->brand_id,
    //                             "product_size_id" => $product_details->product_size_id,
    //                             "product_color_id" => $product_details->product_color_id,
    //                             "name" => $product_details->name,
    //                             "sku" => $product_details->sku,
    //                             "product_type" => $product_details->product_type,
    //                             "cost_price" => $product_details->cost_price,
    //                             "last_cost_price" => $product_details->last_cost_price ?? 0,
    //                             "price" => $product_details->price_2,
    //                             "offer_price" => $sale_price,
    //                             "sale_price" => $sale_price,
    //                             "unit_discount" => $product_details->price_2 - $sale_price,
    //                             "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
    //                             "customer_total_amount" => ($value['customer_price'] ?? ($product_details->customer_price ?? $sale_price)) * $sale_quantity,
    //                             "available_quantity" => $product_details->quantity,
    //                             "quantity" => $sale_quantity,
    //                             // "sale_quantity" => $sale_quantity,
    //                             "sale_quantity" => $value['sale_quantity'],
    //                             "tax_rate" => $product_details->tax_rate,
    //                             "offer_start_date" => $product_details->offer_start_date_2,
    //                             "offer_end_date" => $product_details->offer_end_date_2,
    //                             "customer_id" => $customer_id,
    //                             "subtotal" => $sale_price * $sale_quantity, // Ensure subtotal is calculated
    //                         ];
    //                         $product_has = true;
    //                     } else {
    //                         $update_cart_product_list[] = $value;
    //                     }
    //                 }

    //                 if (!$product_has) {
    //                     // Calculate proper sale price for new product
    //                     if ($type != 3) {
    //                         if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
    //                             $sale_price = $product_details->tier_price_three;
    //                         } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
    //                             $sale_price = $product_details->tier_price_two;
    //                         } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
    //                             $sale_price = $product_details->tier_price_one;
    //                         } elseif ($product_details->offer_price_2 > 0) {
    //                             if (strtotime($product_details->offer_start_date_2) <= strtotime(date('Y-m-d')) &&
    //                                 strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
    //                                 $sale_price = $product_details->offer_price_2;
    //                             } else {
    //                                 $sale_price = $product_details->price_2;
    //                             }
    //                         } else {
    //                             $sale_price = $product_details->price_2;
    //                         }
    //                     }

    //                     $new_product = [
    //                         "product_id" => $product_details->id, // Changed from product_id to id
    //                         "warehouse_id" => $product_details->warehouse_id,
    //                         "brand_id" => $product_details->brand_id,
    //                         "product_size_id" => $product_details->product_size_id,
    //                         "product_color_id" => $product_details->product_color_id,
    //                         "name" => $product_details->name,
    //                         "sku" => $product_details->sku,
    //                         "product_type" => $product_details->product_type,
    //                         "cost_price" => $product_details->cost_price,
    //                         "last_cost_price" => $product_details->last_cost_price ?? 0,
    //                         "price" => $product_details->price_2,
    //                         "offer_price" => $product_details->offer_price_2,
    //                         "sale_price" => $sale_price,
    //                         "unit_discount" => $product_details->price_2 - $sale_price,
    //                         "available_quantity" => $product_details->quantity,
    //                         "quantity" => $sale_quantity,
    //                         "sale_quantity" => $sale_quantity,
    //                         "customer_price" => $existing_customer_price ?? $product_details->customer_price ?? $sale_price,
    //                         "customer_total_amount" => ($existing_customer_price ?? $product_details->customer_price ?? $sale_price) * $sale_quantity,
    //                         "tax_rate" => $product_details->tax_rate,
    //                         "offer_start_date" => $product_details->offer_start_date_2,
    //                         "offer_end_date" => $product_details->offer_end_date_2,
    //                         "customer_id" => $customer_id,
    //                         "subtotal" => $sale_price * $sale_quantity, // Ensure subtotal is calculated
    //                     ];
    //                     $update_cart_product_list[] = $new_product;
    //                 }

    //                 $request->session()->put('update_cart_product_list', $update_cart_product_list);
    //             }
    //         } else {
    //             // Similar logic for web_id != 2
    //             if (!$cart_list) {
    //                 if (strtotime($product_details->offer_start_date) <= strtotime(date('Y-m-d')) &&
    //                     strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
    //                     $offer_price = $product_details->offer_price;
    //                     $sale_price = $product_details->offer_price;
    //                     $customer_price = $product_details->customer_price ?? $sale_price;
    //                 } else {
    //                     $offer_price = 0;
    //                     $customer_price = $product_details->customer_price ?? $product_details->price;
    //                     $sale_price = $product_details->price;
    //                 }

    //                 $update_cart_product_list[] = [
    //                     "product_id" => $product_details->product_id,
    //                     "warehouse_id" => $product_details->warehouse_id,
    //                     "brand_id" => $product_details->brand_id,
    //                     "product_size_id" => $product_details->product_size_id,
    //                     "product_color_id" => $product_details->product_color_id,
    //                     "name" => $product_details->name,
    //                     "sku" => $product_details->sku,
    //                     "product_type" => $product_details->product_type,
    //                     "cost_price" => $product_details->cost_price,
    //                     "price" => $product_details->price_2,
    //                     "offer_price" => $offer_price,
    //                     "sale_price" => $sale_price,
    //                     "last_cost_price" => $product_details->last_cost_price ?? 0,
    //                     "unit_discount" => $product_details->price - $offer_price,
    //                     "customer_price" => $customer_price,
    //                     "customer_total_amount" => $customer_price * $sale_quantity,
    //                     "available_quantity" => $product_details->quantity,
    //                     "quantity" => $sale_quantity,
    //                     "sale_quantity" => $sale_quantity,
    //                     "tax_rate" => $product_details->tax_rate,
    //                     "offer_start_date" => $product_details->offer_start_date,
    //                     "offer_end_date" => $product_details->offer_end_date,
    //                     "customer_id" => $customer_id,
    //                     "subtotal" => $sale_price * $sale_quantity, // Add subtotal calculation here
    //                 ];
    //                 $request->session()->put('update_cart_product_list', $update_cart_product_list);
    //             } else {
    //                 $update_cart_product_list = [];
    //                 $product_has = false;

    //                 foreach ($cart_list as $key => $value) {
    //                     if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {
    //                         if ($type == 1) {
    //                             $sale_quantity = $value['quantity'] + $sale_quantity;
    //                         } else {
    //                             $sale_quantity = $sale_quantity;
    //                         }

    //                         if ($type == 3) {
    //                             $sale_quantity = $request->sale_quantity;
    //                             $sale_price = $sale_price;
    //                         }

    //                         if ($type != 3) {
    //                             if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
    //                                 $sale_price = $product_details->tier_price_three;
    //                             } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
    //                                 $sale_price = $product_details->tier_price_two;
    //                             } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
    //                                 $sale_price = $product_details->tier_price_one;
    //                             } elseif ($product_details->offer_price > 0) {
    //                                 if ($type == 2) {
    //                                     $sale_price = $sale_price;
    //                                 } else {
    //                                     if (strtotime($product_details->offer_start_date) <= strtotime(date('Y-m-d')) &&
    //                                         strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
    //                                         $offer_price = $product_details->offer_price;
    //                                     } else {
    //                                         $offer_price = $product_details->price;
    //                                     }
    //                                     $sale_price = $offer_price;
    //                                 }
    //                             } else {
    //                                 $sale_price = $product_details->price;
    //                             }
    //                         }

    //                         $update_cart_product_list_ar = [
    //                             "product_id" => $product_details->product_id,
    //                             "warehouse_id" => $product_details->warehouse_id,
    //                             "brand_id" => $product_details->brand_id,
    //                             "product_size_id" => $product_details->product_size_id,
    //                             "product_color_id" => $product_details->product_color_id,
    //                             "name" => $product_details->name,
    //                             "sku" => $product_details->sku,
    //                             "product_type" => $product_details->product_type,
    //                             "cost_price" => $product_details->cost_price,
    //                             "last_cost_price" => $product_details->last_cost_price ?? 0,
    //                             "price" => $product_details->price_2,
    //                             "offer_price" => $sale_price,
    //                             "sale_price" => $sale_price,
    //                             "unit_discount" => $product_details->price - $sale_price,
    //                             "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
    //                             "customer_total_amount" => ($value['customer_price'] ?? ($product_details->customer_price ?? $sale_price)) * $sale_quantity,
    //                             "available_quantity" => $product_details->quantity,
    //                             "quantity" => $sale_quantity,
    //                             "sale_quantity" => $value['sale_quantity'],
    //                             "tax_rate" => $product_details->tax_rate,
    //                             "offer_start_date" => $product_details->offer_start_date,
    //                             "offer_end_date" => $product_details->offer_end_date,
    //                             "customer_id" => $customer_id,
    //                             "subtotal" => $sale_price * $sale_quantity, // Add subtotal calculation here
    //                         ];
    //                         $product_has = true;
    //                     } else {
    //                         $update_cart_product_list_ar = $value;
    //                     }
    //                     $update_cart_product_list[] = $update_cart_product_list_ar;
    //                 }

    //                 if (!$product_has) {
    //                     $new_product = [
    //                         "product_id" => $product_details->product_id,
    //                         "warehouse_id" => $product_details->warehouse_id,
    //                         "brand_id" => $product_details->brand_id,
    //                         "product_size_id" => $product_details->product_size_id,
    //                         "product_color_id" => $product_details->product_color_id,
    //                         "name" => $product_details->name,
    //                         "sku" => $product_details->sku,
    //                         "product_type" => $product_details->product_type,
    //                         "customer_price" => $existing_customer_price ?? $product_details->customer_price ?? $sale_price,
    //                         "customer_total_amount" => ($existing_customer_price ?? $product_details->customer_price ?? $sale_price) * $sale_quantity,
    //                         "cost_price" => $product_details->cost_price,
    //                         "last_cost_price" => $product_details->last_cost_price ?? 0,
    //                         "price" => $product_details->price_2,
    //                         "offer_price" => $product_details->offer_price,
    //                         "sale_price" => $sale_price,
    //                         "unit_discount" => $product_details->price - $sale_price,
    //                         "available_quantity" => $product_details->quantity,
    //                         "quantity" => $sale_quantity,
    //                         "sale_quantity" => $sale_quantity,
    //                         "tax_rate" => $product_details->tax_rate,
    //                         "offer_start_date" => $product_details->offer_start_date,
    //                         "offer_end_date" => $product_details->offer_end_date,
    //                         "customer_id" => $customer_id,
    //                         "subtotal" => $sale_price * $sale_quantity, // Add subtotal calculation here
    //                     ];
    //                     $update_cart_product_list[] = $new_product;
    //                 }

    //                 $request->session()->put('update_cart_product_list', $update_cart_product_list);
    //             }
    //         }

    //         $cart_list = $request->session()->get('update_cart_product_list');
    //         $total_amount = 0;
    //         if ($cart_list) {
    //             foreach ($cart_list as $item) {
    //                 $total_amount += $item['subtotal'] ?? ($item['sale_price'] * $item['quantity']);
    //             }
    //         }

    //         return response()->json($product_details);
    //         return response()->json([
    //             'product' => $product_details,
    //             'cart' => $cart_list,
    //             'total_amount' => $total_amount
    //         ]);
    //         } else {
    //             $msg = ['msg' => "Quantity not found!", 'data' => 0];
    //             return response()->json($msg);
    //         }



    // }


    public function update_search_product_details2(Request $request)
    {

        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $web_id = $request->web_id ?? 'nai';
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $sale_price = $request->sale_price;
        $type = $request->type;
        // if (5>3) {

        //     $msg = ['msg' => "Quantity not found!". $web_id, 'data' => 0];
        //     return response()->json($msg);
        // }

        if ($type == 3) {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $product_id)
                ->where('product_prices.warehouse_id', $warehouse_id)->first();
        } else {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $product_id)
                ->where('product_prices.deleted_at',  null)
                ->where('product_prices.warehouse_id', $warehouse_id)->first();
        }


        if ($product_details) {


            $cart_list = $request->session()->get('update_cart_product_list');


            if ($web_id == 2) {
                if (!$cart_list) {
                    if (strtotime($product_details->offer_start_date_2)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
                        $offer_price = $product_details->offer_price_2;
                        $sale_price = $product_details->offer_price_2;
                        $customer_price = $product_details->customer_price ?? $sale_price;
                    } else {
                        $offer_price = 0;
                        $customer_price = 0;
                        $sale_price = $product_details->price_2;
                    }

                    $sale_price = $sale_price ? $sale_price : $product_details->price - $offer_price;

                    $update_cart_product_list[] = array(
                        "product_id" => $product_details->product_id,
                        "warehouse_id" => $product_details->warehouse_id,
                        "brand_id" => $product_details->brand_id,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "name" => $product_details->name,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,

                        "cost_price" => $product_details->cost_price,
                        "last_cost_price" => $product_details->last_cost_price ?? 0,
                        "price" => $product_details->price_2,
                        "offer_price" => $offer_price,
                        "sale_price" => $sale_price,
                        "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
                        "customer_total_amount" => $value['customer_total_amount'] ?? 0,
                        "unit_discount" => $product_details->price_2 - $offer_price,

                        "available_quantity" => $product_details->quantity,
                        "quantity" => $sale_quantity,
                        "sale_quantity" => $sale_quantity,

                        "tax_rate" => $product_details->tax_rate,
                        "offer_start_date" => $product_details->offer_start_date_2,
                        "offer_end_date" => $product_details->offer_end_date_2,

                        "customer_id" => $customer_id,
                    );
                    $request->session()->put('update_cart_product_list', $update_cart_product_list);
                } else {
                    $cart_product_list_pp = Session::get('update_cart_product_list');
                    $product_has = 0;
                    foreach ($cart_list as $key => $value) {

                        if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {


                            if ($type == 1) {
                                $sale_quantity = $value['quantity'] + $sale_quantity;
                            } else {
                                $sale_quantity = $sale_quantity;
                            }

                            if ($type == 3) {
                                $sale_quantity = $request->sale_quantity;
                                $sale_price = $sale_price;
                            }

                            if ($type != 3) {

                                if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                    $sale_price = $product_details->tier_price_three;
                                } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                    $sale_price = $product_details->tier_price_two;
                                } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                    $sale_price = $product_details->tier_price_one;
                                } elseif ($product_details->offer_price_2 > 0) {
                                    if ($type == 2) {
                                        $sale_price = $sale_price;
                                    } else {
                                        if (strtotime($product_details->offer_start_date_2)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
                                            $offer_price = $product_details->offer_price_2;
                                        } else {
                                            $offer_price = $product_details->price_2;
                                        }
                                        $sale_price = $offer_price;
                                    }
                                } else {
                                    $sale_price = $product_details->price_2;
                                }
                            }

                            $update_cart_product_list_ar = array(
                                "product_id" => $product_details->product_id,
                                "warehouse_id" => $product_details->warehouse_id,
                                "brand_id" => $product_details->brand_id,
                                "product_size_id" => $product_details->product_size_id,
                                "product_color_id" => $product_details->product_color_id,

                                "name" => $product_details->name,
                                "sku" => $product_details->sku,
                                "product_type" => $product_details->product_type,

                                "cost_price" => $product_details->cost_price,
                                "last_cost_price" => $product_details->last_cost_price ?? 0,
                                "price" => $product_details->price_2,
                                "offer_price" => $sale_price,
                                "sale_price" => $sale_price,
                                "unit_discount" => $product_details->price_2 - $sale_price,
                                // "customer_price" => $product_details->customer_price ?? 0,
                                // "customer_total_amount" => $product_details->customer_total_amount ?? 0,
                                "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
                                "customer_total_amount" => $value['customer_total_amount'] ?? 0,
                                "available_quantity" => $product_details->quantity,
                                "quantity" => $sale_quantity,
                                "sale_quantity" => $value['sale_quantity'],

                                "tax_rate" => $product_details->tax_rate,
                                "offer_start_date" => $product_details->offer_start_date_2,
                                "offer_end_date" => $product_details->offer_end_date_2,

                                "customer_id" => $customer_id,
                            );


                            $product_has = 1;
                        } else {

                            $update_cart_product_list_ar = array(
                                "product_id" => $value['product_id'],
                                "warehouse_id" => $value['warehouse_id'],
                                "brand_id" => $value['brand_id'],
                                "product_size_id" => $value['product_size_id'],
                                "product_color_id" => $value['product_color_id'],

                                "name" => $value['name'],
                                "sku" => $value['sku'],
                                "product_type" => $value['product_type'],

                                "cost_price" => $value['cost_price'],
                                "last_cost_price" => $value['last_cost_price'],
                                "price" => $value['price'],
                                "offer_price" => $value['offer_price'],
                                "sale_price" => $value['sale_price'],
                                "unit_discount" => $value['unit_discount'],
                                "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
                                "customer_total_amount" => $value['customer_total_amount'] ?? 0,
                                "available_quantity" => $value['available_quantity'],
                                "quantity" => $value['quantity'],
                                "sale_quantity" => $value['sale_quantity'],

                                "tax_rate" => $value['tax_rate'],
                                "offer_start_date" => $value['offer_start_date'],
                                "offer_end_date" => $value['offer_end_date'],

                                "customer_id" => $customer_id,
                            );
                        }
                        $update_cart_product_list[] = $update_cart_product_list_ar;
                    }

                    $request->session()->forget('update_cart_product_list');

                    $request->session()->put('update_cart_product_list', $update_cart_product_list);

                    if ($product_has == 0) {

                        if ($type != 3) {

                            if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                $sale_price = $product_details->tier_price_three;
                            } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                $sale_price = $product_details->tier_price_two;
                            } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                $sale_price = $product_details->tier_price_one;
                            } elseif ($product_details->offer_price_2 > 0) {
                                if ($type == 2) {
                                    $sale_price = $sale_price;
                                } else {
                                    if (strtotime($product_details->offer_start_date_2)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
                                        $offer_price = $product_details->offer_price_2;
                                    } else {
                                        $offer_price = $product_details->price_2;
                                    }
                                    $sale_price = $offer_price;
                                }
                            } else {
                                $sale_price = $product_details->price_2;
                            }
                        }

                        $update_cart_product_list = array(
                            "product_id" => $product_details->product_id,
                            "warehouse_id" => $product_details->warehouse_id,
                            "brand_id" => $product_details->brand_id,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,

                            "name" => $product_details->name,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,

                            "cost_price" => $product_details->cost_price,
                            "last_cost_price" => $product_details->last_cost_price ?? 0,
                            "price" => $product_details->price_2,
                            "offer_price" => $product_details->offer_price_2,
                            "sale_price" => $sale_price,
                            "unit_discount" => $product_details->price - $sale_price,
                            "available_quantity" => $product_details->quantity,
                            "quantity" => $sale_quantity,
                            "sale_quantity" => $sale_quantity,

                            "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
                            "customer_total_amount" => $value['customer_total_amount'] ?? 0,
                            "tax_rate" => $product_details->tax_rate,
                            "offer_start_date" => $product_details->offer_start_date_2,
                            "offer_end_date" => $product_details->offer_end_date_2,

                            "customer_id" => $customer_id,
                        );
                        $request->session()->push('update_cart_product_list', $update_cart_product_list);
                    }
                    //return $update_cart_product_list;
                }
            } else {
                if (!$cart_list) {
                    // return strtotime($product_details->offer_end_date);
                    if (strtotime($product_details->offer_start_date)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                        $offer_price = $product_details->offer_price;
                        $sale_price = $product_details->offer_price;
                    } else {
                        $offer_price = 0;
                        $sale_price = $product_details->price;
                    }

                    $sale_price = $sale_price ? $sale_price : $product_details->price - $offer_price;

                    $update_cart_product_list[] = array(
                        "product_id" => $product_details->product_id,
                        "warehouse_id" => $product_details->warehouse_id,
                        "brand_id" => $product_details->brand_id,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "name" => $product_details->name,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,


                        "cost_price" => $product_details->cost_price,
                        "price" => $product_details->price,
                        "offer_price" => $offer_price,
                        "sale_price" => $sale_price,
                        "last_cost_price" => $product_details->last_cost_price ?? 0,
                        "unit_discount" => $product_details->price - $offer_price,

                        "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
                        "customer_total_amount" => $value['customer_total_amount'] ?? 0,
                        "available_quantity" => $product_details->quantity,
                        "quantity" => $sale_quantity,
                        "sale_quantity" => $sale_quantity,

                        "tax_rate" => $product_details->tax_rate,
                        "offer_start_date" => $product_details->offer_start_date,
                        "offer_end_date" => $product_details->offer_end_date,

                        "customer_id" => $customer_id,
                    );
                    $request->session()->put('update_cart_product_list', $update_cart_product_list);
                } else {
                    $cart_product_list_pp = Session::get('update_cart_product_list');
                    $product_has = 0;
                    foreach ($cart_list as $key => $value) {

                        if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {

                            if ($type == 1) {
                                $sale_quantity = $value['quantity'] + $sale_quantity;
                            } else {
                                $sale_quantity = $sale_quantity;
                            }

                            if ($type == 3) {
                                $sale_quantity = $request->sale_quantity;
                                $sale_price = $sale_price;
                            }

                            if ($type != 3) {

                                if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                    $sale_price = $product_details->tier_price_three;
                                } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                    $sale_price = $product_details->tier_price_two;
                                } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                    $sale_price = $product_details->tier_price_one;
                                } elseif ($product_details->offer_price > 0) {
                                    if ($type == 2) {
                                        $sale_price = $sale_price;
                                    } else {
                                        if (strtotime($product_details->offer_start_date)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                                            $offer_price = $product_details->offer_price;
                                        } else {
                                            $offer_price = $product_details->price;
                                        }
                                        $sale_price = $offer_price;
                                    }
                                } else {
                                    $sale_price = $product_details->price;
                                }
                            }

                            $update_cart_product_list_ar = array(
                                "product_id" => $product_details->product_id,
                                "warehouse_id" => $product_details->warehouse_id,
                                "brand_id" => $product_details->brand_id,
                                "product_size_id" => $product_details->product_size_id,
                                "product_color_id" => $product_details->product_color_id,

                                "name" => $product_details->name,
                                "sku" => $product_details->sku,
                                "product_type" => $product_details->product_type,

                                "cost_price" => $product_details->cost_price,
                                "last_cost_price" => $product_details->last_cost_price ?? 0,
                                "price" => $product_details->price,
                                "offer_price" => $sale_price,
                                "sale_price" => $sale_price,
                                "unit_discount" => $product_details->price - $sale_price,

                                "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
                                "customer_total_amount" => $value['customer_total_amount'] ?? 0,
                                "available_quantity" => $product_details->quantity,
                                "quantity" => $sale_quantity,
                                "sale_quantity" => $value['sale_quantity'],

                                "tax_rate" => $product_details->tax_rate,
                                "offer_start_date" => $product_details->offer_start_date,
                                "offer_end_date" => $product_details->offer_end_date,

                                "customer_id" => $customer_id,
                            );


                            $product_has = 1;
                        } else {

                            $update_cart_product_list_ar = array(
                                "product_id" => $value['product_id'],
                                "warehouse_id" => $value['warehouse_id'],
                                "brand_id" => $value['brand_id'],
                                "product_size_id" => $value['product_size_id'],
                                "product_color_id" => $value['product_color_id'],

                                "name" => $value['name'],
                                "sku" => $value['sku'],
                                "product_type" => $value['product_type'],

                                "cost_price" => $value['cost_price'],
                                "last_cost_price" => $value['last_cost_price'],
                                "price" => $value['price'],
                                "offer_price" => $value['offer_price'],
                                "sale_price" => $value['sale_price'],
                                "unit_discount" => $value['unit_discount'],

                                "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
                                "customer_total_amount" => $value['customer_total_amount'] ?? 0,
                                "available_quantity" => $value['available_quantity'],
                                "quantity" => $value['quantity'],
                                "sale_quantity" => $value['sale_quantity'],

                                "tax_rate" => $value['tax_rate'],
                                "offer_start_date" => $value['offer_start_date'],
                                "offer_end_date" => $value['offer_end_date'],

                                "customer_id" => $customer_id,
                            );
                        }
                        $update_cart_product_list[] = $update_cart_product_list_ar;
                    }

                    $request->session()->forget('update_cart_product_list');

                    $request->session()->put('update_cart_product_list', $update_cart_product_list);

                    if ($product_has == 0) {

                        if ($type != 3) {

                            if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                $sale_price = $product_details->tier_price_three;
                            } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                $sale_price = $product_details->tier_price_two;
                            } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                $sale_price = $product_details->tier_price_one;
                            } elseif ($product_details->offer_price > 0) {
                                if ($type == 2) {
                                    $sale_price = $sale_price;
                                } else {
                                    if (strtotime($product_details->offer_start_date)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                                        $offer_price = $product_details->offer_price;
                                    } else {
                                        $offer_price = $product_details->price;
                                    }
                                    $sale_price = $offer_price;
                                }
                            } else {
                                $sale_price = $product_details->price;
                            }
                        }

                        $update_cart_product_list = array(
                            "product_id" => $product_details->product_id,
                            "warehouse_id" => $product_details->warehouse_id,
                            "brand_id" => $product_details->brand_id,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,

                            "name" => $product_details->name,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,

                            "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
                            "customer_total_amount" => $value['customer_total_amount'] ?? 0,
                            "cost_price" => $product_details->cost_price,
                            "last_cost_price" => $product_details->last_cost_price ?? 0,
                            "price" => $product_details->price,
                            "offer_price" => $product_details->offer_price,
                            "sale_price" => $sale_price,
                            "unit_discount" => $product_details->price - $sale_price,
                            "available_quantity" => $product_details->quantity,
                            "quantity" => $sale_quantity,
                            "sale_quantity" => $sale_quantity,

                            "tax_rate" => $product_details->tax_rate,
                            "offer_start_date" => $product_details->offer_start_date,
                            "offer_end_date" => $product_details->offer_end_date,

                            "customer_id" => $customer_id,
                        );
                        $request->session()->push('update_cart_product_list', $update_cart_product_list);
                    }
                    //return $update_cart_product_list;
                }
            }

            return response()->json($product_details);
        } else {
            // $request->session()->forget('update_cart_product_list');

            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }



    public function update_search_product_details(Request $request)
    {
        $isReseller = $request->isReseller;
        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $web_id = $request->web_id ?? 'nai';
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $sale_price = $request->sale_price;
        $type = $request->type;
        $index = $request->index ?? null;
        $customer_price = $request->customer_price ?? null;

        // Handle customer price update separately
        if ($type == 4) {
            $products = Session::get('update_cart_product_list');
            if (isset($products[$index])) {
                $products[$index]['customer_price'] = $customer_price;
                $products[$index]['customer_total_amount'] = $customer_price * $products[$index]['quantity'];
                $request->session()->put('update_cart_product_list', $products);
            }
            return response()->json(['success' => true]);
        }

        if ($type == 3) {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $product_id)
                ->where('product_prices.warehouse_id', $warehouse_id)->first();
        } else {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $product_id)
                ->where('product_prices.deleted_at', null)
                ->where('product_prices.warehouse_id', $warehouse_id)->first();
        }

        if ($product_details) {
            $cart_list = $request->session()->get('update_cart_product_list');

            if ($web_id == 2) {
                if (!$cart_list) {
                    if (strtotime($product_details->offer_start_date_2) <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
                        $offer_price = $product_details->offer_price_2;
                        $sale_price = $product_details->offer_price_2;
                        $customer_price = $product_details->customer_price ?? $sale_price;
                    } else {
                        $offer_price = 0;
                        $customer_price = 0;
                        $sale_price = $product_details->price_2;
                    }

                    $sale_price = $sale_price ? $sale_price : $product_details->price - $offer_price;

                    $update_cart_product_list[] = array(
                        "product_id" => $product_details->product_id,
                        "warehouse_id" => $product_details->warehouse_id,
                        "brand_id" => $product_details->brand_id,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "name" => $product_details->name,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "cost_price" => $product_details->cost_price,
                        "last_cost_price" => $product_details->last_cost_price ?? 0,
                        "price" => $product_details->price_2,
                        "offer_price" => $offer_price,
                        "sale_price" => $sale_price,
                        "customer_price" => $customer_price,
                        "customer_total_amount" => $customer_price * $sale_quantity,
                        "unit_discount" => $product_details->price_2 - $offer_price,
                        "available_quantity" => $product_details->quantity,
                        "quantity" => $sale_quantity,
                        "sale_quantity" => $sale_quantity,
                        "tax_rate" => $product_details->tax_rate,
                        "offer_start_date" => $product_details->offer_start_date_2,
                        "offer_end_date" => $product_details->offer_end_date_2,
                        "customer_id" => $customer_id,
                    );
                    $request->session()->put('update_cart_product_list', $update_cart_product_list);
                } else {
                    $cart_product_list_pp = Session::get('update_cart_product_list');
                    $product_has = 0;
                    foreach ($cart_list as $key => $value) {
                        if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {
                            if ($type == 1) {
                                $sale_quantity = $value['quantity'] + $sale_quantity;
                            } else {
                                $sale_quantity = $sale_quantity;
                            }

                            if ($type == 3) {
                                $sale_quantity = $request->sale_quantity;
                                $sale_price = $sale_price;
                            }

                            if ($type != 3) {
                                if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                    $sale_price = $product_details->tier_price_three;
                                } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                    $sale_price = $product_details->tier_price_two;
                                } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                    $sale_price = $product_details->tier_price_one;
                                } elseif ($product_details->offer_price_2 > 0) {
                                    if ($type == 2) {
                                        $sale_price = $sale_price;
                                    } else {
                                        if (strtotime($product_details->offer_start_date_2) <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
                                            $offer_price = $product_details->offer_price_2;
                                        } else {
                                            $offer_price = $product_details->price_2;
                                        }
                                        $sale_price = $offer_price;
                                    }
                                } else {
                                    $sale_price = $product_details->price_2;
                                }
                            }



                            $update_cart_product_list_ar = array(
                                "product_id" => $product_details->product_id,
                                "warehouse_id" => $product_details->warehouse_id,
                                "brand_id" => $product_details->brand_id,
                                "product_size_id" => $product_details->product_size_id,
                                "product_color_id" => $product_details->product_color_id,
                                "name" => $product_details->name,
                                "sku" => $product_details->sku,
                                "product_type" => $product_details->product_type,
                                "cost_price" => $product_details->cost_price,
                                "last_cost_price" => $product_details->last_cost_price ?? 0,
                                "price" => $product_details->price_2,
                                "offer_price" => $sale_price,
                                "sale_price" => $sale_price,
                                "unit_discount" => $product_details->price_2 - $sale_price,
                                "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
                                "customer_total_amount" => ($value['customer_price'] ?? ($product_details->customer_price ?? $sale_price)) * $sale_quantity,
                                "available_quantity" => $product_details->quantity,
                                "quantity" => $sale_quantity,
                                "sale_quantity" => $value['sale_quantity'],
                                "tax_rate" => $product_details->tax_rate,
                                "offer_start_date" => $product_details->offer_start_date_2,
                                "offer_end_date" => $product_details->offer_end_date_2,
                                "customer_id" => $customer_id,
                            );

                            $product_has = 1;
                        } else {
                            $update_cart_product_list_ar = array(
                                "product_id" => $value['product_id'],
                                "warehouse_id" => $value['warehouse_id'],
                                "brand_id" => $value['brand_id'],
                                "product_size_id" => $value['product_size_id'],
                                "product_color_id" => $value['product_color_id'],
                                "name" => $value['name'],
                                "sku" => $value['sku'],
                                "product_type" => $value['product_type'],
                                "cost_price" => $value['cost_price'],
                                "last_cost_price" => $value['last_cost_price'],
                                "price" => $value['price'],
                                "offer_price" => $value['offer_price'],
                                "sale_price" => $value['sale_price'],
                                "unit_discount" => $value['unit_discount'],
                                "customer_price" => $value['customer_price'],
                                "customer_total_amount" => $value['customer_total_amount'],
                                "available_quantity" => $value['available_quantity'],
                                "quantity" => $value['quantity'],
                                "sale_quantity" => $value['sale_quantity'],
                                "tax_rate" => $value['tax_rate'],
                                "offer_start_date" => $value['offer_start_date'],
                                "offer_end_date" => $value['offer_end_date'],
                                "customer_id" => $customer_id,
                            );
                        }
                        $update_cart_product_list[] = $update_cart_product_list_ar;
                    }

                    $request->session()->forget('update_cart_product_list');
                    $request->session()->put('update_cart_product_list', $update_cart_product_list);

                    if ($product_has == 0) {
                        if ($type != 3) {
                            if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                $sale_price = $product_details->tier_price_three;
                            } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                $sale_price = $product_details->tier_price_two;
                            } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                $sale_price = $product_details->tier_price_one;
                            } elseif ($product_details->offer_price_2 > 0) {
                                if ($type == 2) {
                                    $sale_price = $sale_price;
                                } else {
                                    if (strtotime($product_details->offer_start_date_2) <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date_2) >= strtotime(date('Y-m-d'))) {
                                        $offer_price = $product_details->offer_price_2;
                                    } else {
                                        $offer_price = $product_details->price_2;
                                    }
                                    $sale_price = $offer_price;
                                }
                            } else {
                                $sale_price = $product_details->price_2;
                            }
                        }

                        $update_cart_product_list = array(
                            "product_id" => $product_details->product_id,
                            "warehouse_id" => $product_details->warehouse_id,
                            "brand_id" => $product_details->brand_id,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "name" => $product_details->name,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "cost_price" => $product_details->cost_price,
                            "last_cost_price" => $product_details->last_cost_price ?? 0,
                            "price" => $product_details->price_2,
                            "offer_price" => $product_details->offer_price_2,
                            "sale_price" => $sale_price,
                            "unit_discount" => $product_details->price - $sale_price,
                            "available_quantity" => $product_details->quantity,
                            "quantity" => $sale_quantity,
                            "sale_quantity" => $sale_quantity,
                            "customer_price" => $product_details->customer_price ?? $sale_price,
                            "customer_total_amount" => ($product_details->customer_price ?? $sale_price) * $sale_quantity,
                            "tax_rate" => $product_details->tax_rate,
                            "offer_start_date" => $product_details->offer_start_date_2,
                            "offer_end_date" => $product_details->offer_end_date_2,
                            "customer_id" => $customer_id,
                        );
                        $request->session()->push('update_cart_product_list', $update_cart_product_list);
                    }
                }
            } else {
                if (!$cart_list) {
                    if (strtotime($product_details->offer_start_date) <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                        $offer_price = $product_details->offer_price;
                        $sale_price = $product_details->offer_price;
                    } else {
                        $offer_price = 0;
                        $sale_price = $product_details->price;
                    }

                    $sale_price = $sale_price ? $sale_price : $product_details->price - $offer_price;

                    $update_cart_product_list[] = array(
                        "product_id" => $product_details->product_id,
                        "warehouse_id" => $product_details->warehouse_id,
                        "brand_id" => $product_details->brand_id,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "name" => $product_details->name,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "cost_price" => $product_details->cost_price,
                        "price" => $product_details->price,
                        "offer_price" => $offer_price,
                        "sale_price" => $sale_price,
                        "last_cost_price" => $product_details->last_cost_price ?? 0,
                        "unit_discount" => $product_details->price - $offer_price,
                        "customer_price" => $product_details->customer_price ?? $sale_price,
                        "customer_total_amount" => ($product_details->customer_price ?? $sale_price) * $sale_quantity,
                        "available_quantity" => $product_details->quantity,
                        "quantity" => $sale_quantity,
                        "sale_quantity" => $sale_quantity,
                        "tax_rate" => $product_details->tax_rate,
                        "offer_start_date" => $product_details->offer_start_date,
                        "offer_end_date" => $product_details->offer_end_date,
                        "customer_id" => $customer_id,
                    );
                    $request->session()->put('update_cart_product_list', $update_cart_product_list);
                } else {
                    $cart_product_list_pp = Session::get('update_cart_product_list');
                    $product_has = 0;
                    foreach ($cart_list as $key => $value) {
                        if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {
                            if ($type == 1) {
                                $sale_quantity = $value['quantity'] + $sale_quantity;
                            } else {
                                $sale_quantity = $sale_quantity;
                            }

                            if ($type == 3) {
                                $sale_quantity = $request->sale_quantity;
                                $sale_price = $sale_price;
                            }

                            if ($type != 3) {
                                if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                    $sale_price = $product_details->tier_price_three;
                                } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                    $sale_price = $product_details->tier_price_two;
                                } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                    $sale_price = $product_details->tier_price_one;
                                } elseif ($product_details->offer_price > 0) {
                                    if ($type == 2) {
                                        $sale_price = $sale_price;
                                    } else {
                                        if (strtotime($product_details->offer_start_date) <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                                            $offer_price = $product_details->offer_price;
                                        } else {
                                            $offer_price = $product_details->price;
                                        }
                                        $sale_price = $offer_price;
                                    }
                                } else {
                                    $sale_price = $product_details->price;
                                }
                            }

                            $update_cart_product_list_ar = array(
                                "product_id" => $product_details->product_id,
                                "warehouse_id" => $product_details->warehouse_id,
                                "brand_id" => $product_details->brand_id,
                                "product_size_id" => $product_details->product_size_id,
                                "product_color_id" => $product_details->product_color_id,
                                "name" => $product_details->name,
                                "sku" => $product_details->sku,
                                "product_type" => $product_details->product_type,
                                "cost_price" => $product_details->cost_price,
                                "last_cost_price" => $product_details->last_cost_price ?? 0,
                                "price" => $product_details->price,
                                "offer_price" => $sale_price,
                                "sale_price" => $sale_price,
                                "unit_discount" => $product_details->price - $sale_price,
                                "customer_price" => $value['customer_price'] ?? ($product_details->customer_price ?? $sale_price),
                                "customer_total_amount" => ($value['customer_price'] ?? ($product_details->customer_price ?? $sale_price)) * $sale_quantity,
                                "available_quantity" => $product_details->quantity,
                                "quantity" => $sale_quantity,
                                "sale_quantity" => $value['sale_quantity'],
                                "tax_rate" => $product_details->tax_rate,
                                "offer_start_date" => $product_details->offer_start_date,
                                "offer_end_date" => $product_details->offer_end_date,
                                "customer_id" => $customer_id,
                            );

                            $product_has = 1;
                        } else {
                            $update_cart_product_list_ar = array(
                                "product_id" => $value['product_id'],
                                "warehouse_id" => $value['warehouse_id'],
                                "brand_id" => $value['brand_id'],
                                "product_size_id" => $value['product_size_id'],
                                "product_color_id" => $value['product_color_id'],
                                "name" => $value['name'],
                                "sku" => $value['sku'],
                                "product_type" => $value['product_type'],
                                "cost_price" => $value['cost_price'],
                                "last_cost_price" => $value['last_cost_price'],
                                "price" => $value['price'],
                                "offer_price" => $value['offer_price'],
                                "sale_price" => $value['sale_price'],
                                "unit_discount" => $value['unit_discount'],
                                "customer_price" => $value['customer_price'],
                                "customer_total_amount" => $value['customer_total_amount'],
                                "available_quantity" => $value['available_quantity'],
                                "quantity" => $value['quantity'],
                                "sale_quantity" => $value['sale_quantity'],
                                "tax_rate" => $value['tax_rate'],
                                "offer_start_date" => $value['offer_start_date'],
                                "offer_end_date" => $value['offer_end_date'],
                                "customer_id" => $customer_id,
                            );
                        }
                        $update_cart_product_list[] = $update_cart_product_list_ar;
                    }

                    $request->session()->forget('update_cart_product_list');
                    $request->session()->put('update_cart_product_list', $update_cart_product_list);

                    if ($product_has == 0) {
                        if ($type != 3) {
                            if ($product_details->tier_quantity_three <= $sale_quantity && $product_details->tier_quantity_three != 0) {
                                $sale_price = $product_details->tier_price_three;
                            } elseif ($product_details->tier_quantity_two <= $sale_quantity && $product_details->tier_quantity_two != 0) {
                                $sale_price = $product_details->tier_price_two;
                            } elseif ($product_details->tier_quantity_one <= $sale_quantity && $product_details->tier_quantity_one != 0) {
                                $sale_price = $product_details->tier_price_one;
                            } elseif ($product_details->offer_price > 0) {
                                if ($type == 2) {
                                    $sale_price = $sale_price;
                                } else {
                                    if (strtotime($product_details->offer_start_date) <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                                        $offer_price = $product_details->offer_price;
                                    } else {
                                        $offer_price = $product_details->price;
                                    }
                                    $sale_price = $offer_price;
                                }
                            } else {
                                $sale_price = $product_details->price;
                            }
                        }

                        if ($isReseller) {
                            $wholesalePrice = Product::find($product_details->product_id)->wholesale_price;
                            $sale_price = $wholesalePrice;
                        }

                        $update_cart_product_list = array(
                            "product_id" => $product_details->product_id,
                            "warehouse_id" => $product_details->warehouse_id,
                            "brand_id" => $product_details->brand_id,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "name" => $product_details->name,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "customer_price" => $product_details->customer_price ?? $sale_price,
                            "customer_total_amount" => ($product_details->customer_price ?? $sale_price) * $sale_quantity,
                            "cost_price" => $product_details->cost_price,
                            "last_cost_price" => $product_details->last_cost_price ?? 0,
                            "price" => $product_details->price,
                            "offer_price" => $product_details->offer_price,
                            "sale_price" => $sale_price,
                            "unit_discount" => $product_details->price - $sale_price,
                            "available_quantity" => $product_details->quantity,
                            "quantity" => $sale_quantity,
                            "sale_quantity" => $sale_quantity,
                            "tax_rate" => $product_details->tax_rate,
                            "offer_start_date" => $product_details->offer_start_date,
                            "offer_end_date" => $product_details->offer_end_date,
                            "customer_id" => $customer_id,
                        );
                        $request->session()->push('update_cart_product_list', $update_cart_product_list);
                    }
                }
            }

            return response()->json($product_details);
        } else {
            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }


    public function update_sales_get_total_amount_quantity(Request $request)
    {
        $cart_list = $request->session()->get('update_cart_product_list');

        $data = [
            'sale_quantity' => 0,
            'sale_amount' => 0,
            'unit_price' => 0,
            'total_discount' => 0,
        ];

        if ($cart_list) {
            foreach ($cart_list as $key => $value) {
                $data['unit_price'] += $value['price'];
                $data['total_discount'] += $value['unit_discount'] * $value['quantity'];
                $data['sale_quantity'] += $value['quantity'];
                $data['sale_amount'] += $value['quantity'] * $value['sale_price'];
            }
        }

        return response()->json($data);
    }


    public function update_sales_cart_product_delete(Request $request)
    {
        $product_id = $request->product_id;
        $cart_list = $request->session()->get('update_cart_product_list');

        if (!$cart_list) {
            // If the cart is empty, return an empty response
            return response()->json([]);
        }

        // Filter out the product to be deleted
        $updated_cart_list = array_filter($cart_list, function ($item) use ($product_id) {
            return $item['product_id'] != $product_id;
        });

        // Re-index the array to avoid issues with JSON encoding
        $updated_cart_list = array_values($updated_cart_list);

        // Update the session with the new cart list
        $request->session()->put('update_cart_product_list', $updated_cart_list);

        // Return the updated cart list as JSON
        return response()->json($updated_cart_list);
    }

    public function update(Request $request, $id, RecordLockService $lockService)
    {
        $total_qty = $request->quantity1;
        $sub_total = $request->sub_total_amount;
        $shipping = $request->shipping_charge ? $request->shipping_charge : 0;
        $order_discount = $request->order_discount ? $request->order_discount : 0;
        $tax_id = $request->taxes_id;
        $taxes_value = $request->taxes_value ? $request->taxes_value : 0;
        $coupon_discount_amount = 0;

        $tax = TaxRate::where('id', $tax_id)->pluck('rate')->first();

        $customer_details = CustomerAddress::where('customer_id', $request->customer_id)->first();

        $old_order_data = ProductOrder::find($id);

        if (Session::has('update_cart_product_list')) {
            $products = Session::get('update_cart_product_list');

            $unit_price = 0;
            $item_Qty = 0;

            $product_items = [];
            $total_price_value = 0;
            foreach ($products as $index => $product) {
                $customer_price = $request->input("customer_price.$index") ?? $product['customer_price'] ?? $product['sale_price'];
                $customer_total_amount = $customer_price * $product['quantity'];

                $product_item = [
                    'product_id' => $product['product_id'],
                    'warehouse_id' => $request->warehouse_id,
                    'customer_id' => $request->customer_id,
                    'brand_id' => $product['brand_id'],
                    'product_name' => $product['name'],
                    'product_sku' => $product['sku'],
                    'product_type' => $product['product_type'],
                    'cost_price' => $product['cost_price'],
                    'product_size_id' => $product['product_size_id'],
                    'product_color_id' => $product['product_color_id'],
                    'unit_price' => $product['price'],
                    'price' => $product['sale_price'],
                    'last_cost_price' => $product['last_cost_price'] ?? 0,
                    "customer_price" => $customer_price,
                    "customer_total_amount" => $customer_total_amount,
                    'quantity' => $product['quantity'],
                    'sale_quantity' => $product['quantity'],
                    'sale_quantity_main' => $product['sale_quantity'],
                    'discount' => $request->discounts,
                    'total_amount' => $product['sale_price'] * $product['quantity'],
                    'reseller_package_type' => $request->reseller_package_type,
                    'reseller_package_price' => $request->reseller_package_price,
                ];
                // return $product_item;

                array_push($product_items, $product_item);

                $unit_price += $product['price'];
                $item_Qty += $product['quantity'];
                $without_discount_total_amount = $unit_price * $item_Qty;
                $total_price_value = $total_price_value + ($product['sale_price'] * $product['quantity']);
            }

            $sub_total = $request->sub_total_amount + $taxes_value;
            $due_total = $request->due;
            if ($old_order_data->coupon_code != '' && $old_order_data->coupon_code != 0.00) {
                $couponData = Coupon::where('coupon_code', $old_order_data->coupon_code)->first();
                if ($couponData->coupon_type == 'percentage') {
                    $coupon_discount_amount = floor(($total_price_value / 100) * $couponData->value);
                    $sub_total = $sub_total - $coupon_discount_amount;
                    $due_total = $due_total - $coupon_discount_amount;
                }
            }

            $product_order = [
                'customer_id' => $request->customer_id,
                'biller_id' => Auth::user()->id,
                'warehouse_id' => $request->warehouse_id,
                'customer_type' => 'register',
                'company' => 'ABCD',
                'reference_no' => $request->reference_no,
                'total_amount' => $request->sub_total_amount,
                'tax_rate_id' => $request->taxes_id,
                'taxes_value' => $taxes_value,
                'coupon_discount' => $coupon_discount_amount,
                'shipping_charge' => $shipping,
                'sub_total' =>  $sub_total + $shipping,
                'order_discount' => $order_discount,
                'total_qty' => $total_qty,
                'grand_total' => $sub_total + $shipping - $order_discount,
                'paid' => $request->paid,
                'due' => $due_total,
                'reseller_package_type' => $request->reseller_package_type,
                'reseller_package_price' => $request->reseller_package_price,
                'order_status' => $request->order_status,
                'reson_for_cancellation' => $request->reson_for_cancellation ? $request->reson_for_cancellation : NULL,
                'payment_term' => $request->payment_term,
                'payment_status' => $request->payment_status,
                'order_date' => $request->order_date,
                'sale_note' => $request->sale_note,
                'staff_note' => $request->staff_note,
                // 'customer_price' => $request->customer_price,
            ];
            // return $product_order;

            $productOrder = ProductOrder::findOrFail($id);
            $productOrder->update($product_order);

            $order_details = ProductOrder::with('order_items')->findOrFail($id);

            if ($request->paid > 0 && $request->payment_status > 0) {
                $customer_payment_info = CustomerPayment::where('sales_id', $id)->get();

                if ($customer_payment_info->isNotEmpty()) {
                    foreach ($customer_payment_info as $customer_payments_data) {
                        $delete_data = [
                            'deleted_at' => now()
                        ];
                        CustomerPayment::where('id', $customer_payments_data->id)->update($delete_data);
                    }
                }

                $customer_payment = [
                    'customer_id' => $request->customer_id,
                    'sales_id' => $id,
                    'amount' => $request->paid,
                    'paid_by' => $request->payment_term,
                    'note' => "This payment is updated or Order <strong> $id </strong> Edit",
                    'date' => now(),
                    'status' => 1,
                ];
                CustomerPayment::create($customer_payment);
            }

            if ($product_order['order_status'] == 0) {
                foreach ($order_details->order_items as $item) {
                    ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->increment('quantity', $item->quantity);

                    if ($item['product_type'] == 3) {
                        $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                        foreach ($combo_products as $combo_item_data) {
                            ProductPrice::where('product_id', $combo_item_data['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->increment('quantity', $item['quantity']);
                        }
                    }
                }
            } else {
                foreach ($order_details->order_items as $item) {
                    ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->increment('quantity', $item->quantity);

                    if ($item['product_type'] == 3) {
                        $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                        foreach ($combo_products as $combo_item_data) {
                            ProductPrice::where('product_id', $combo_item_data['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->increment('quantity', $item['quantity']);
                        }
                    }
                }

                $productOrder->order_items()->forcedelete();
                $productOrder->order_items()->createMany($product_items);

                foreach ($product_items as $item) {
                    ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->decrement('quantity', $item['quantity']);

                    if ($item['product_type'] == 3) {
                        $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                        foreach ($combo_products as $combo_item_data) {
                            ProductPrice::where('product_id', $combo_item_data['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->decrement('quantity', $item['quantity']);
                        }
                    }
                }
            }

            $request->session()->forget('update_cart_product_list');

            $redirectUrl = 'admin/sales/list';
            if ($request->has('warehouse_id_filter') && $request->warehouse_id_filter) {
                $redirectUrl = 'admin/sales/warehouse/' . $request->warehouse_id_filter;
            } elseif ($request->has('reseller_id_filter') && $request->reseller_id_filter) {
                $redirectUrl = 'admin/sales/resellersales/' . $request->reseller_id_filter;
            }

            $params = [];
            if ($request->has('page') && $request->page) {
                $params['page'] = $request->page;
            }
            if ($request->has('keyword') && $request->keyword) {
                $params['keyword'] = $request->keyword;
            }
            $params['updated_id'] = $id;

            $redirectUrl .= '?' . http_build_query($params);

            $order = ProductOrder::find($id);
            if ($order) $lockService->release($order, auth()->id());

            return redirect($redirectUrl)->with('success', 'Product Sale Updated Successfully!!!');
        } else {
            $request->session()->forget('update_cart_product_list');

            $sale = ProductOrder::find($id);
            if ($sale) $lockService->release($sale, auth()->id());

            return redirect()->back()->with('error', 'Plese add minimum one items !!!');
        }
    }


    // sales details update
    public function updateDetails(Request $request, $id)
    {
        // return 'hi';
        //print_r($request);exit;
        $total_qty = $request->quantity1;
        $sub_total = $request->sub_total_amount;
        $shipping = $request->shipping_charge ? $request->shipping_charge : 0;
        $order_discount = $request->order_discount ? $request->order_discount : 0;
        $tax_id = $request->taxes_id;
        $taxes_value = $request->taxes_value ? $request->taxes_value : 0;
        $coupon_discount_amount = 0;

        $tax = TaxRate::where('id', $tax_id)->pluck('rate')->first();

        $customer_details = CustomerAddress::where('customer_id', $request->customer_id)->first();

        $old_order_data = ProductOrder::find($id);

        if (Session::has('update_cart_product_list')) {
            $products = Session::get('update_cart_product_list');

            $unit_price = 0;
            $item_Qty = 0;

            $product_items = [];
            $total_price_value = 0;
            foreach ($products as $product) {
                $product_item = [
                    'product_id' => $product['product_id'],
                    'warehouse_id' => $request->warehouse_id,
                    'customer_id' => $request->customer_id,
                    'brand_id' => $product['brand_id'],
                    'product_name' => $product['name'],
                    'product_sku' => $product['sku'],
                    'product_type' => $product['product_type'],
                    'cost_price' => $product['cost_price'],

                    'product_size_id' => $product['product_size_id'],
                    'product_color_id' => $product['product_color_id'],

                    'unit_price' => $product['price'],
                    // 'unit_discount' => $product['unit_discount'],
                    'price' => $product['sale_price'],
                    'quantity' => $product['quantity'],
                    'sale_quantity' => $product['quantity'],
                    'sale_quantity_main' => $product['sale_quantity'],
                    'discount' => $request->discounts,
                    // 'tax_rate_id' => $request->taxes_id,
                    // 'taxes_value' => ceil(($product['sale_price'] / 100) * $product['tax_rate']),
                    'total_amount' => $product['sale_price'] * $product['quantity'],

                ];

                array_push($product_items, $product_item);

                $unit_price += $product['price'];
                $item_Qty += $product['quantity'];
                $without_discount_total_amount = $unit_price * $item_Qty;
                $total_price_value = $total_price_value + ($product['sale_price'] * $product['quantity']);
            }

            // if ($request->hasfile('attachment')) {
            //     $attachment = $request->file('attachment');
            //     $folder = 'files';
            //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
            // }


            $sub_total = $request->sub_total_amount + $taxes_value;
            $due_total = $request->due;
            if ($old_order_data->coupon_code != '' && $old_order_data->coupon_code != 0.00) {
                $couponData = Coupon::where('coupon_code', $old_order_data->coupon_code)->first();
                if ($couponData->coupon_type == 'percentage') {
                    $coupon_discount_amount = floor(($total_price_value / 100) * $couponData->value);
                    $sub_total = $sub_total - $coupon_discount_amount;
                    $due_total = $due_total - $coupon_discount_amount;
                }
            }

            $product_order = [
                'customer_id' => $request->customer_id,
                'biller_id' => Auth::user()->id,
                'warehouse_id' => $request->warehouse_id,
                //'division_id' => $customer_details ? $customer_details->division_id : $old_order_data->division_id,
                //'district_id' => $customer_details ? $customer_details->district_id : $old_order_data->district_id,
                //'area_id' => $customer_details ? $customer_details->area_id : $old_order_data->area_id,

                //'billing_division_id' => $customer_details ? $customer_details->division_id : $old_order_data->division_id,
                //'billing_district_id' => $customer_details ? $customer_details->district_id : $old_order_data->district_id,
                //'billing_area_id' => $customer_details ? $customer_details->area_id : $old_order_data->area_id,

                'customer_type' => 'register',

                //'name' => $customer_details ? $customer_details->name : $old_order_data->name,
                //'phone' => $customer_details ? $customer_details->phone : $old_order_data->phone,
                //'email' => $customer_details ? $customer_details->email : $old_order_data->email,
                //'address' => $customer_details ? $customer_details->address : $old_order_data->address,
                'company' => 'ABCD',

                //'billing_name' => $customer_details ? $customer_details->name : $old_order_data->name,
                //'billing_phone' => $customer_details ? $customer_details->phone : $old_order_data->phone,
                //'billing_email' => $customer_details ? $customer_details->email : $old_order_data->email,
                //'billing_address' => $customer_details ? $customer_details->address : $old_order_data->address,
                //'billing_company' => 'ABCD',
                'reference_no' => $request->reference_no,

                'total_amount' => $request->sub_total_amount,
                'tax_rate_id' => $request->taxes_id,
                'taxes_value' => $taxes_value,
                'coupon_discount' => $coupon_discount_amount,
                'shipping_charge' => $shipping,
                'sub_total' =>  $sub_total + $shipping,
                'order_discount' => $order_discount,
                'total_qty' => $total_qty,
                'grand_total' => $sub_total + $shipping - $order_discount,

                'paid' => $request->paid,
                'due' => $due_total,

                'order_status' => $request->order_status,
                'reson_for_cancellation' => $request->reson_for_cancellation ? $request->reson_for_cancellation : NULL,
                'payment_term' => $request->payment_term,
                'payment_status' => $request->payment_status,
                // 'attachment' => $attachment,

                'order_date' => $request->order_date,
                'sale_note' => $request->sale_note,
                'staff_note' => $request->staff_note,

                // 'product_items' =>$product_items


            ];

            // return $product_order;

            $productOrder = ProductOrder::findOrFail($id);
            $productOrder->update($product_order);

            $order_details = ProductOrder::with('order_items')->findOrFail($id);

            if ($request->paid > 0 && $request->payment_status > 0) {
                // Fetch customer payment information
                $customer_payment_info = CustomerPayment::where('sales_id', $id)->get();

                // Check if payment information exists
                if ($customer_payment_info->isNotEmpty()) {
                    foreach ($customer_payment_info as $customer_payments_data) {
                        // Prepare the data for soft delete
                        $delete_data = [
                            'deleted_at' => now()
                        ];

                        // Perform the update for soft delete
                        CustomerPayment::where('id', $customer_payments_data->id)->update($delete_data);
                    }
                }

                // Create a new payment record
                $customer_payment = [
                    'customer_id' => $request->customer_id,
                    'sales_id' => $id,
                    'amount' => $request->paid,
                    'paid_by' => $request->payment_term,
                    'note' => "This payment is updated or Order <strong> $id </strong> Edit",
                    'date' => now(),
                    'status' => 1,
                ];
                CustomerPayment::create($customer_payment);
            }

            if ($product_order['order_status'] == 0) {
                foreach ($order_details->order_items as $item) {
                    // return  $item->product_id;
                    ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->increment('quantity', $item->quantity);

                    if ($item['product_type'] == 3) {
                        $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                        foreach ($combo_products as $combo_item_data) {
                            ProductPrice::where('product_id', $combo_item_data['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->increment('quantity', $item['quantity']);
                        }
                    }
                }
            } else {
                foreach ($order_details->order_items as $item) {
                    // return  $item->product_id;
                    ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->increment('quantity', $item->quantity);

                    if ($item['product_type'] == 3) {
                        $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                        foreach ($combo_products as $combo_item_data) {
                            ProductPrice::where('product_id', $combo_item_data['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->increment('quantity', $item['quantity']);
                        }
                    }
                }



                $productOrder->order_items()->forcedelete();
                $productOrder->order_items()->createMany($product_items);

                foreach ($product_items as $item) {
                    // return  $item['product_id'];

                    ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->decrement('quantity', $item['quantity']);

                    if ($item['product_type'] == 3) {
                        $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                        foreach ($combo_products as $combo_item_data) {
                            ProductPrice::where('product_id', $combo_item_data['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->decrement('quantity', $item['quantity']);
                        }
                    }
                }
            }
            $request->session()->forget('update_cart_product_list');

            return redirect()->route('admin.customer.details', ['id' => $id])
                ->with('success', 'Product Sale Updated Successfully!!!');
        } else {
            $request->session()->forget('update_cart_product_list');

            return redirect()->back()->with('error', 'Plese add minimum one items !!!');
        }
    }

    // sales details update
    public function updateDetails2(Request $request, $id)
    {
        // return 'hi';
        //print_r($request);exit;
        $total_qty = $request->quantity1;
        $sub_total = $request->sub_total_amount;
        $shipping = $request->shipping_charge ? $request->shipping_charge : 0;
        $order_discount = $request->order_discount ? $request->order_discount : 0;
        $tax_id = $request->taxes_id;
        $taxes_value = $request->taxes_value ? $request->taxes_value : 0;
        $coupon_discount_amount = 0;

        $tax = TaxRate::where('id', $tax_id)->pluck('rate')->first();

        $customer_details = CustomerAddress::where('customer_id', $request->customer_id)->first();

        $old_order_data = ProductOrder::find($id);

        if (Session::has('update_cart_product_list')) {
            $products = Session::get('update_cart_product_list');

            $unit_price = 0;
            $item_Qty = 0;

            $product_items = [];
            $total_price_value = 0;
            foreach ($products as $product) {
                $product_item = [
                    'product_id' => $product['product_id'],
                    'warehouse_id' => $request->warehouse_id,
                    'customer_id' => $request->customer_id,
                    'brand_id' => $product['brand_id'],
                    'product_name' => $product['name'],
                    'product_sku' => $product['sku'],
                    'product_type' => $product['product_type'],
                    'cost_price' => $product['cost_price'],

                    'product_size_id' => $product['product_size_id'],
                    'product_color_id' => $product['product_color_id'],

                    'unit_price' => $product['price'],
                    // 'unit_discount' => $product['unit_discount'],
                    'price' => $product['sale_price'],
                    'quantity' => $product['quantity'],
                    'sale_quantity' => $product['quantity'],
                    'sale_quantity_main' => $product['sale_quantity'],
                    'discount' => $request->discounts,
                    // 'tax_rate_id' => $request->taxes_id,
                    // 'taxes_value' => ceil(($product['sale_price'] / 100) * $product['tax_rate']),
                    'total_amount' => $product['sale_price'] * $product['quantity'],

                ];

                array_push($product_items, $product_item);

                $unit_price += $product['price'];
                $item_Qty += $product['quantity'];
                $without_discount_total_amount = $unit_price * $item_Qty;
                $total_price_value = $total_price_value + ($product['sale_price'] * $product['quantity']);
            }

            // if ($request->hasfile('attachment')) {
            //     $attachment = $request->file('attachment');
            //     $folder = 'files';
            //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
            // }


            $sub_total = $request->sub_total_amount + $taxes_value;
            $due_total = $request->due;
            if ($old_order_data->coupon_code != '' && $old_order_data->coupon_code != 0.00) {
                $couponData = Coupon::where('coupon_code', $old_order_data->coupon_code)->first();
                if ($couponData->coupon_type == 'percentage') {
                    $coupon_discount_amount = floor(($total_price_value / 100) * $couponData->value);
                    $sub_total = $sub_total - $coupon_discount_amount;
                    $due_total = $due_total - $coupon_discount_amount;
                }
            }

            $product_order = [
                'customer_id' => $request->customer_id,
                'biller_id' => Auth::user()->id,
                'warehouse_id' => $request->warehouse_id,
                //'division_id' => $customer_details ? $customer_details->division_id : $old_order_data->division_id,
                //'district_id' => $customer_details ? $customer_details->district_id : $old_order_data->district_id,
                //'area_id' => $customer_details ? $customer_details->area_id : $old_order_data->area_id,

                //'billing_division_id' => $customer_details ? $customer_details->division_id : $old_order_data->division_id,
                //'billing_district_id' => $customer_details ? $customer_details->district_id : $old_order_data->district_id,
                //'billing_area_id' => $customer_details ? $customer_details->area_id : $old_order_data->area_id,

                'customer_type' => 'register',

                //'name' => $customer_details ? $customer_details->name : $old_order_data->name,
                //'phone' => $customer_details ? $customer_details->phone : $old_order_data->phone,
                //'email' => $customer_details ? $customer_details->email : $old_order_data->email,
                //'address' => $customer_details ? $customer_details->address : $old_order_data->address,
                'company' => 'ABCD',

                //'billing_name' => $customer_details ? $customer_details->name : $old_order_data->name,
                //'billing_phone' => $customer_details ? $customer_details->phone : $old_order_data->phone,
                //'billing_email' => $customer_details ? $customer_details->email : $old_order_data->email,
                //'billing_address' => $customer_details ? $customer_details->address : $old_order_data->address,
                //'billing_company' => 'ABCD',
                'reference_no' => $request->reference_no,

                'total_amount' => $request->sub_total_amount,
                'tax_rate_id' => $request->taxes_id,
                'taxes_value' => $taxes_value,
                'coupon_discount' => $coupon_discount_amount,
                'shipping_charge' => $shipping,
                'sub_total' =>  $sub_total + $shipping,
                'order_discount' => $order_discount,
                'total_qty' => $total_qty,
                'grand_total' => $sub_total + $shipping - $order_discount,

                'paid' => $request->paid,
                'due' => $due_total,

                'order_status' => $request->order_status,
                'reson_for_cancellation' => $request->reson_for_cancellation ? $request->reson_for_cancellation : NULL,
                'payment_term' => $request->payment_term,
                'payment_status' => $request->payment_status,
                // 'attachment' => $attachment,

                'order_date' => $request->order_date,
                'sale_note' => $request->sale_note,
                'staff_note' => $request->staff_note,

                // 'product_items' =>$product_items


            ];

            // return $product_order;

            $productOrder = ProductOrder::findOrFail($id);
            $productOrder->update($product_order);

            $order_details = ProductOrder::with('order_items')->findOrFail($id);

            if ($request->paid > 0 && $request->payment_status > 0) {
                // Fetch customer payment information
                $customer_payment_info = CustomerPayment::where('sales_id', $id)->get();

                // Check if payment information exists
                if ($customer_payment_info->isNotEmpty()) {
                    foreach ($customer_payment_info as $customer_payments_data) {
                        // Prepare the data for soft delete
                        $delete_data = [
                            'deleted_at' => now()
                        ];

                        // Perform the update for soft delete
                        CustomerPayment::where('id', $customer_payments_data->id)->update($delete_data);
                    }
                }

                // Create a new payment record
                $customer_payment = [
                    'customer_id' => $request->customer_id,
                    'sales_id' => $id,
                    'amount' => $request->paid,
                    'paid_by' => $request->payment_term,
                    'note' => "This payment is updated or Order <strong> $id </strong> Edit",
                    'date' => now(),
                    'status' => 1,
                ];
                CustomerPayment::create($customer_payment);
            }

            if ($product_order['order_status'] == 0) {
                foreach ($order_details->order_items as $item) {
                    // return  $item->product_id;
                    ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->increment('quantity', $item->quantity);

                    if ($item['product_type'] == 3) {
                        $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                        foreach ($combo_products as $combo_item_data) {
                            ProductPrice::where('product_id', $combo_item_data['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->increment('quantity', $item['quantity']);
                        }
                    }
                }
            } else {
                foreach ($order_details->order_items as $item) {
                    // return  $item->product_id;
                    ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->increment('quantity', $item->quantity);

                    if ($item['product_type'] == 3) {
                        $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                        foreach ($combo_products as $combo_item_data) {
                            ProductPrice::where('product_id', $combo_item_data['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->increment('quantity', $item['quantity']);
                        }
                    }
                }



                $productOrder->order_items()->forcedelete();
                $productOrder->order_items()->createMany($product_items);

                foreach ($product_items as $item) {
                    // return  $item['product_id'];

                    ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->decrement('quantity', $item['quantity']);

                    if ($item['product_type'] == 3) {
                        $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                        foreach ($combo_products as $combo_item_data) {
                            ProductPrice::where('product_id', $combo_item_data['product_id'])
                                ->where('warehouse_id', $item['warehouse_id'])
                                ->decrement('quantity', $item['quantity']);
                        }
                    }
                }
            }
            $request->session()->forget('update_cart_product_list');

            return redirect()->route('admin.customer.details', ['id' => $id])
                ->with('success', 'Product Sale Updated Successfully!!!');
        } else {
            $request->session()->forget('update_cart_product_list');

            return redirect()->back()->with('error', 'Plese add minimum one items !!!');
        }
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $order = ProductOrder::with('order_items')->findOrFail($id);

            $order->delete();

            foreach ($order->order_items as $item) {
                if ($item->product_type == 3) {
                    // Handle combo products
                    $combo_products = ComboProduct::where('combo_product_id', $item->product_id)->get();

                    foreach ($combo_products as $combo_item_data) {
                        ProductPrice::where('product_id', $combo_item_data->product_id)
                            ->where('warehouse_id', $item->warehouse_id)
                            ->increment('quantity', $item->quantity);
                    }
                } else {
                    ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->increment('quantity', $item->quantity);

                }
            }
        });

        return redirect()->back()->with('error', 'Sales Deleted successfully');
    }

    /*  public function sales_get_total_amount_quantity(Request $request)
    {
        $cart_list = $request->session()->get('cart_product_list');
        $data['sale_quantity'] = 0;
        $data['sale_amount'] = 0;
        $data['unit_price'] = 0;
        $data['offer_price'] = 0;
        $data['adminsaleing_price'] = 0;
        $data['discount'] = 0;
        foreach ($cart_list as $key => $value) {

            $data['unit_price'] +=  $value['price'];
            $data['offer_price'] +=  $value['offer_price'];
            $data['discount'] += $value['offer_price'] > 0 ? ($value['price'] - $value['offer_price']) * $value['sale_quantity'] : 0;
            $data['sale_quantity'] +=  $value['sale_quantity'];
            if($value['offer_price']>0 && $value['adminsaleing_price']==0){
                $data['sale_amount'] +=  $value['sale_quantity'] * $value['offer_price'];
            }else{
				if($value['adminsaleing_price']==0){
					$data['sale_amount'] +=  $value['sale_quantity'] * $value['price'] ;
				}else{
					$data['sale_amount'] +=  $value['sale_quantity'] * $value['adminsaleing_price'] ;
				}

            }

        }
        return response()->json($data);
        // return $amount;
    }*/

    /* public function sales_get_total_amount_quantity(Request $request)
    {
        $cart_list = $request->session()->get('cart_product_list', []);
        //return response()->json(['cart_list' => $cart_list]);
        // Initialize data
        $data = [
            'sale_quantity' => 0,
            'sale_amount' => 0,
            'unit_price' => 0,
            'offer_price' => 0,
            'adminsaleing_price' => 0,
            'discount' => 0,
        ];
		//return $cart_list;

        // Process each item in the cart
        foreach ($cart_list as $item) {
            $item_price = $item['price'] ?? 0;
            $item_offer_price = $item['offer_price'] ?? 0;
            $item_sale_quantity = $item['sale_quantity'] ?? 0;
            $item_admin_price = $item['adminsaleing_price'] ?? 0;
            $offer_start_date = $item['offer_start_date'] ?? 0;
            $offer_end_date = $item['offer_end_date'] ?? 0;

            $data['unit_price'] += $item_price;
            $data['offer_price'] += $item_offer_price;
            $data['sale_quantity'] += $item_sale_quantity;

            // Calculate discount
            if ($item_offer_price > 0 && $item_admin_price == 0 && $offer_start_date<= strtotime(date('Y-m-d')) && $offer_end_date>= strtotime(date('Y-m-d'))) {
                $data['discount'] += ($item_price - $item_offer_price) * $item_sale_quantity;
            }

            // Calculate sale amount
            if ($item_admin_price > 0) {
                $data['sale_amount'] += $item_sale_quantity * $item_admin_price;
            } elseif ($item_offer_price > 0 && $offer_start_date<= strtotime(date('Y-m-d')) && $offer_end_date>= strtotime(date('Y-m-d'))) {
                $data['sale_amount'] += $item_sale_quantity * $item_offer_price;
            } else {
                $data['sale_amount'] += $item_sale_quantity * $item_price;
            }
        }

        // Return calculated data
        return response()->json($data);
    }*/
    public function sales_get_total_amount_quantity(Request $request)
    {
        $cart_list = $request->session()->get('cart_product_list', []);

        // Initialize data
        $data = [
            'sale_quantity' => 0,
            'sale_amount' => 0,
            'unit_price' => 0,
            'offer_price' => 0,
            'adminsaleing_price' => 0,
            'discount' => 0,
        ];

        $today = strtotime(date('Y-m-d'));

        foreach ($cart_list as $item) {
            $item_price = $item['price'] ?? 0;
            $item_offer_price = $item['offer_price'] ?? 0;
            $item_sale_quantity = $item['sale_quantity'] ?? 0;
            $item_admin_price = $item['adminsaleing_price'] ?? 0;

            // Convert offer dates safely
            $offer_start_date = !empty($item['offer_start_date']) ? strtotime($item['offer_start_date']) : null;
            $offer_end_date   = !empty($item['offer_end_date']) ? strtotime($item['offer_end_date']) : null;

            // Total quantities
            $data['sale_quantity'] += $item_sale_quantity;

            // Total base & offer price (multiplied by quantity)
            $data['unit_price'] += $item_price * $item_sale_quantity;
            $data['offer_price'] += $item_offer_price * $item_sale_quantity;

            // Discount logic
            if (
                $item_offer_price > 0 && $item_admin_price == 0
                && $offer_start_date && $offer_end_date
                && $offer_start_date <= $today && $offer_end_date >= $today
            ) {

                $data['discount'] += ($item_price - $item_offer_price) * $item_sale_quantity;
            }

            // Sale amount logic
            if ($item_admin_price > 0) {
                $data['sale_amount'] += $item_sale_quantity * $item_admin_price;
            } elseif (
                $item_offer_price > 0 && $offer_start_date && $offer_end_date
                && $offer_start_date <= $today && $offer_end_date >= $today
            ) {

                $data['sale_amount'] += $item_sale_quantity * $item_offer_price;
            } else {
                $data['sale_amount'] += $item_sale_quantity * $item_price;
            }
        }

        return response()->json($data);
    }



    // public function sales_cart_product_delete(Request $request)
    // {
    // 	$product_id = $request->product_id;
    // 	$customer_id = $request->customer_id;
    // 	$cart_list = $request->session()->get('cart_product_list', []);

    // 	if (empty($cart_list)) {
    // 		$request->session()->forget('cart_product_list');
    // 		return response()->json(['status' => 0, 'message' => 'Cart is empty']);
    // 	}

    // 	$updated_cart_list = [];

    // 	foreach ($cart_list as $key => $value) {
    // 		// Check if the current product is not the one to be deleted
    // 		//return $value['product_id'];
    // 		if ($value['product_id'] != $product_id) {
    // 			//return $product_id.'here';
    // 			$updated_cart_list[] = [
    // 				"product_id" => $value['product_id'],
    // 				"warehouse_id" => $value['warehouse_id'],
    // 				"brand_id" => $value['brand_id'],
    // 				"sku" => $value['sku'],
    // 				"product_type" => $value['product_type'],
    // 				"product_size_id" => $value['product_size_id'],
    // 				"product_color_id" => $value['product_color_id'],
    // 				"cost_price" => $value['cost_price'],
    // 				"name" => $value['name'],
    // 				"price" => $value['price'], // Correctly assigned
    // 				"adminsaleing_price" => $value['adminsaleing_price'], // Fixed key conflict
    // 				"sale_price" => $value['sale_price'],
    // 				"last_cost_price" => $value['last_cost_price'],
    // 				"unit_price" => $value['unit_price'],
    // 				"offer_price" => $value['offer_price'],
    // 				"quantity" => $value['quantity'],
    // 				"sale_quantity" => $value['sale_quantity'],
    // 				"tax_rate" => $value['tax_rate'],
    // 				"offer_start_date" => $value['offer_start_date'],
    // 				"offer_end_date" => $value['offer_end_date'],
    // 				"customer_id" => $customer_id,
    // 			];
    // 		}
    // 	}

    // 	// Update the session with the new cart list or clear it if empty
    // 	if (empty($updated_cart_list)) {
    // 		$request->session()->forget('cart_product_list');
    // 	} else {
    // 		$request->session()->put('cart_product_list', $updated_cart_list);
    // 	}

    // 	return response()->json($updated_cart_list);
    // }


    public function sales_cart_product_delete(Request $request)
    {
        $product_id = $request->product_id;
        $customer_id = $request->customer_id;
        $cart_list = $request->session()->get('cart_product_list', []);

        if (empty($cart_list)) {
            $request->session()->forget('cart_product_list');
            return response()->json([]);
        }

        $updated_cart_list = [];

        foreach ($cart_list as $value) {
            // Check if the current product is not the one to be deleted
            if ($value['product_id'] != $product_id) {
                // Preserve existing cart item attributes with null safety for standard keys
                $item = $value;
                $item['last_cost_price']    = $value['last_cost_price'] ?? 0;
                $item['adminsaleing_price']  = $value['adminsaleing_price'] ?? 0;
                $item['unit_price']         = $value['unit_price'] ?? ($value['price'] ?? 0);
                $item['price']              = $value['price'] ?? ($value['unit_price'] ?? 0);
                $item['sale_price']         = $value['sale_price'] ?? ($value['price'] ?? 0);
                $item['offer_price']        = $value['offer_price'] ?? 0;
                $item['quantity']           = $value['quantity'] ?? 0;
                $item['sale_quantity']      = $value['sale_quantity'] ?? 1;
                $item['tax_rate']           = $value['tax_rate'] ?? 0;
                $item['customer_id']        = $customer_id ?: ($value['customer_id'] ?? null);
                $updated_cart_list[] = $item;
            }
        }

        // Update the session with the new cart list or clear it if empty
        if (empty($updated_cart_list)) {
            $request->session()->forget('cart_product_list');
        } else {
            $request->session()->put('cart_product_list', $updated_cart_list);
        }

        return response()->json($updated_cart_list);
    }


    /*public function sales_cart_product_delete(Request $request)
    {
        $product_id = $request->product_id;
        $customer_id = $request->customer_id;
        $cart_list = $request->session()->get('cart_product_list');
        if (!$cart_list) {
            $request->session()->forget('cart_product_list');
            return 0;
        } else {
            $cart_product_list_pp = Session::get('cart_product_list');
            foreach ($cart_list as $key => $value) {

                if ($cart_product_list_pp[$key]['product_id'] == $product_id) {
                } else {

                    $cart_product_list_ar = array(
                        "product_id" => $cart_product_list_pp[$key]['product_id'],
                        "warehouse_id" => $cart_product_list_pp[$key]['warehouse_id'],
                        "brand_id" => $cart_product_list_pp[$key]['brand_id'],
                        "sku" => $cart_product_list_pp[$key]['sku'],
                        "product_type" => $cart_product_list_pp[$key]['product_type'],
                        "product_size_id" => $cart_product_list_pp[$key]['product_size_id'],
                        "product_color_id" => $cart_product_list_pp[$key]['product_color_id'],
                        "cost_price" => $cart_product_list_pp[$key]['cost_price'],
                        "name" => $cart_product_list_pp[$key]['name'],
                        "price" => $cart_product_list_pp[$key]['price'],
                        "price" => $cart_product_list_pp[$key]['adminsaleing_price'],
                        "sale_price" => $cart_product_list_pp[$key]['sale_price'],
                        "offer_price" => $cart_product_list_pp[$key]['offer_price'],
                        "quantity" => $cart_product_list_pp[$key]['quantity'],
                        "sale_quantity" => $cart_product_list_pp[$key]['sale_quantity'],
                        "tax_rate" => $cart_product_list_pp[$key]['tax_rate'],
                        "offer_start_date" => $cart_product_list_pp[$key]['offer_start_date'],
                        "offer_end_date" => $cart_product_list_pp[$key]['offer_end_date'],

                        "customer_id" => $customer_id,
                    );
                    $cart_product_list[] = $cart_product_list_ar;
                }
            }
            $request->session()->forget('cart_product_list');

            $request->session()->put('cart_product_list', $cart_product_list);
            return response()->json($cart_product_list);
        }
    }*/
    /*	public function sales_get_total_amount_quantity(Request $request)
	{
		$cart_list = $request->session()->get('cart_product_list', []);
		$data = [
			'sale_quantity' => 0,
			'sale_amount' => 0,
			'unit_price' => 0,
			'offer_price' => 0,
			'adminsaleing_price' => 0,
			'discount' => 0,
		];

		foreach ($cart_list as $item) {
			$sale_quantity = $item['sale_quantity'] ?? 0;
			$price = $item['price'] ?? 0;
			$offer_price = $item['offer_price'] ?? 0;
			$admin_price = $item['adminsaleing_price'] ?? 0;

			$data['unit_price'] += $price;
			$data['offer_price'] += $offer_price;
			$data['sale_quantity'] += $sale_quantity;

			if ($offer_price > 0 && $admin_price == 0) {
				$data['discount'] += ($price - $offer_price) * $sale_quantity;
			}

			if ($admin_price > 0) {
				$data['sale_amount'] += $sale_quantity * $admin_price;
			} elseif ($offer_price > 0) {
				$data['sale_amount'] += $sale_quantity * $offer_price;
			} else {
				$data['sale_amount'] += $sale_quantity * $price;
			}
		}

		return response()->json($data);
	}*/


    public function deliveries()
    {
        return view('admin.pages.sales.delivery');
    }

    public function giftCard()
    {
        return view('admin.pages.sales.giftcard');
    }

    public function generatePDF($id)
    {
        $data =  ProductOrder::with('order_items', 'area', 'district', 'warehouse', 'user', 'tax_rate')->findOrFail($id);
        $pdf = PDF::loadView('admin.pages.sales.myPDF', ['order_detail' => $data]);

        return $pdf->download('Order-' . $data->order_date . '-' . $data->id . '.pdf');
    }

    public function printInvoice($id)
    {
        $product_order = ['print_status' => 1];

        $productOrder = ProductOrder::findOrFail($id);
        $productOrder->update($product_order);

        $data =  ProductOrder::with('order_items', 'area', 'district', 'warehouse', 'user')->findOrFail($id);
        $sales_return = ProductReturn::with(['customer', 'user', 'warehouse', 'product_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('order_id', $id)->get();
        return view('admin.pages.sales.printInvoice', compact('data', 'sales_return'));
    }

    public function printStoreInvoice($id)
    {
        $product_order = ['print_status' => 1];

        $productOrder = ProductOrder::findOrFail($id);
        $productOrder->update($product_order);

        $data =  ProductOrder::with('order_items', 'area', 'district', 'warehouse', 'user')->findOrFail($id);
        $sales_return = ProductReturn::with(['customer', 'user', 'warehouse', 'product_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('order_id', $id)->get();
        return view('admin.pages.sales.printStoreInvoice', compact('data', 'sales_return'));
    }
    //reseller invoice function
    public function printResellerInvoice($id)
    {
        $product_order = ['print_status' => 1];

        $productOrder = ProductOrder::findOrFail($id);
        $productOrder->update($product_order);
        $packetsize = PacketSize::orderBy('id', 'ASC')->get();

        $data =  ProductOrder::with('order_items', 'area', 'district', 'warehouse', 'user', 'packetsize', 'resellerStore', 'resellerStoreAddress')->findOrFail($id);
        $sales_return = ProductReturn::with(['customer', 'user', 'warehouse', 'product_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('order_id', $id)->get();
        return view('admin.pages.sales.reseller.printResellerInvoice', compact('data', 'sales_return', 'packetsize'));
    }

    public function printCustomerInvoice($id)
    {
        $product_order = ['print_status' => 1];

        $productOrder = ProductOrder::findOrFail($id);
        $productOrder->update($product_order);

        $data =  ProductOrder::with('order_items', 'area', 'district','warehouse', 'user', 'resellerStore', 'resellerStoreAddress', 'reseller.resellerStores')->findOrFail($id);
        $sales_return = ProductReturn::with(['customer', 'user', 'warehouse', 'product_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('order_id', $id)->get();
        return view('admin.pages.sales.reseller.printCustomerInvoice', compact('data', 'sales_return'));
    }
    //reseller invoice function

    public function salesSearch(Request $request, $id)
    {
        $warehouse = Warehouse::orderBy('name', 'ASC')->get();
        $data['product'] = Product::where('id', $id)->first(['name', 'sku']);
        $data['order_item'] = ProductOrderItem::with(['order', 'product' => function ($query) {
            $query->with('brand', 'productColor', 'productSize', 'productImages');
        }])
            ->where('product_id', $id)
            ->where('deleted_at', NULL)
            ->get();
        //return $data;
        $request->session()->put('product_sales_data',  $data);

        return view('admin.pages.product.sales-search', compact('warehouse', 'id', 'data'));
    }

    public function salesSearchExcel(Request $request)
    {
        $data = $request->session()->get('product_sales_data');
        $exl = Excel::download(new SaleSearchReportExport($data), $data['product']->sku . '.xlsx');
        ob_end_clean();
        return $exl;
    }
    public function salesSerachPdf(Request $request)
    {
        $data = $request->session()->get('product_sales_data');
        //view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.sales-search-pdf', ['data' => $data]);
        return $pdf->download($data['product']->sku . '.pdf');
    }

    public function saleDetails(Request $request)
    {
        if ($request->start_date) {
            $start_date = $request->start_date . ' 00:00:01';
        } else {
            $start_date = NULL;
        }
        if ($request->end_date) {
            $end_date = $request->end_date . ' 23:59:59';
        } else {
            $end_date = NULL;
        }

        $product_id = $request->product_id;
        // `id` has to be selected or neither the eager loads nor
        // resolveFeatureImage() can match a row to its images.
        $data['product'] = Product::with(['files', 'productImages'])
            ->where('id', $product_id)
            ->first(['id', 'name', 'sku']);

        $data['order_item'] = ProductOrderItem::with(['product' => function ($query) {
            $query->with('brand', 'productColor', 'productSize');
        }, 'order'])
            ->where('product_id', $product_id)
            ->withFilters(
                $start_date,
                $end_date,
                $request->warehouse_id,
                $request->status
            )
            ->get();

        $request->session()->put('sales_details_data',  $data);

        return view('admin.pages.product.sales-details', compact('data'));
    }

    public function salesDetailsExcel(Request $request)
    {
        $data = $request->session()->get('sales_details_data');
        $exl = Excel::download(new SalesDetailsExport($data), $data['product']->sku . '.xlsx');
        ob_end_clean();
        return $exl;
    }

    public function salesDetailsPdf(Request $request)
    {
        $data = $request->session()->get('sales_details_data');
        // view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.product.sales-details-pdf', ['data' => $data]);
        return $pdf->download($data['product']->sku . '.pdf');
    }

    public function customerUpdate(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        $customer = [
            'company' => $request->company,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id,
        ];

        ProductOrder::findOrFail($id)->update($customer);

        return redirect()->route('admin.sales.edit', $id)->with('info', 'Customer Info Updated successfully!');
    }

    public function customerShow(Request $request)
    {
        $result = ProductOrder::findOrFail($request->id);
        $view = view('admin.pages.sales.customer-details', compact('result'))->render();
        return response()->json(['html' => $view]);
    }

    public function getCustomerArea(Request $request)
    {
        if ($request->ajax()) {
            $district_id = $request->district_id;

            $data['areas'] = Area::where('district_id', $district_id)->get();
            return response()->json($data);
        }
    }

    public function sale_return(Request $request, $id, RecordLockService $lockService)
    {
        $order_details = ProductOrder::with(['warehouse', 'customer', 'order_items'])
            ->findOrFail($id);

        if ((int) $order_details->delivary_method === 1 && (int) $order_details->payment_status === 1) {
            return redirect()->back()->with('error', 'Paid dropship orders cannot be returned.');
        }

        $lockResult = $lockService->acquire($order_details, auth()->id(), auth()->user()->name);
        if (!$lockResult['acquired']) {
            return redirect()->back()->with('error', "This order is currently being processed for return by {$lockResult['locked_by']}. Please try again later.");
        }

        foreach ($order_details->order_items as $item) {

            $return_item_list[] = array(
                "product_order_id" => $id,
                "warehouse_id" => $item->warehouse_id,
                "customer_id" => $order_details->customer_id,
                "product_id" => $item->product_id,

                "product_name" => $item->product_name,
                "product_sku" => $item->product_sku,
                "product_type" => $item->product_type,

                "brand_id" => $item->brand_id,
                "product_size_id" => $item->product_size_id,
                "product_color_id" => $item->product_color_id,

                "cost_price" => $item->cost_price,
                "unit_price" => $item->unit_price,
                "unit_discount" => $item->unit_discount,
                "price" => $item->price,
                "quantity" => $item->quantity,
                "old_quantity" => $item->sale_quantity,
                "total_discount" => $item->total_discount,
                "total_amount" => $item->total_amount,
            );
        }

        $data['order_id'] = $order_details->id;
        $data['warehouseId'] = $order_details->warehouse_id;
        $data['warehouseName'] = $order_details->warehouse->name;
        $data['customerId'] = $order_details->customer_id;
        $data['customerName'] = $order_details->name;

        $request->session()->put('product_order_data', $return_item_list);
        // return $order_details;
        $order_details =  $request->session()->get('product_order_data');

        $billers = Auth::user();
        return view('admin.pages.sales.retrun-sale', compact('billers', 'data'));
    }

    public function get_sales_histroy(Request $request)
    {
        $page = $request->page;
        $keyword = $request->keyword;
        $per_page_filter = $request->per_page_filter;
        $shop_filter = $request->shop_filter;
        $warehouse_id_filter = $request->warehouse_id_filter;
        $reseller_id_filter = $request->reseller_id_filter;
        $result = ProductOrder::findOrFail($request->id);
        return response()->json([
            'result' => $result,
            'page' => $page,
            'keyword' => $keyword,
            'per_page_filter' => $per_page_filter,
            'shop_filter' => $shop_filter,
            'warehouse_id_filter' => $warehouse_id_filter,
            'reseller_id_filter' => $reseller_id_filter
        ]);
    }

    public function sales_payment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        try {

            DB::transaction(function () use ($request, &$redirectUrl) {

                // Lock order row for preventing concurrent payment issue
                $result = ProductOrder::lockForUpdate()->findOrFail($request->sales_id);

                // Fresh values from DB
                $currentDue = (float) $result->due;
                $currentPaid = (float) $result->paid;
                $totalAmount = (float) $result->total_amount;

                $amount = (float) $request->amount;

                // Prevent invalid payment
                if ($currentDue <= 0) {
                    throw new \Exception('This invoice is already fully paid.');
                }

                // Prevent overpayment
                if ($amount > $currentDue) {
                    throw new \Exception('Payment amount exceeds due amount.');
                }

                $present_due = $currentDue - $amount;
                $present_paid = $currentPaid + $amount;

                // Payment status
                if ($present_due <= 0) {
                    $payment_status = 1; // Paid
                } elseif ($present_paid > 0) {
                    $payment_status = 2; // Partial
                } else {
                    $payment_status = 0; // Due
                }

                // Sync customer payment fields for reseller orders only when fully paid
                $customer_paid = null;
                $customer_due = null;
                $customer_payment_status = null;

                if ($result->reseller_id != 0
                    && !empty($result->reseller_store_id)
                    && $present_due <= 0) {
                    $customer_paid = (float) $result->customer_total_price ?? 0;
                    $customer_due = 0;
                    $customer_payment_status = 1; // Paid
                } elseif ($result->reseller_id != 0
                    && !empty($result->reseller_store_id)
                    && $present_due > 0) {
                    $customer_paid = $result->customer_paid + $amount;
                    $customer_due = $result->customer_due - $amount;
                    if($customer_due <= 0){
                        $customer_payment_status = 1; // Paid
                    }else{
                        $customer_payment_status = 2; // Partial
                    }
                }

                // Update sales order
                $result->update(array_filter([
                    'due' => $present_due,
                    'paid' => $present_paid,
                    'payment_status' => $payment_status,
                    'customer_paid' => $customer_paid,
                    'customer_due' => $customer_due,
                    'customer_payment_status' => $customer_payment_status,
                ], fn ($value) => $value !== null));

                // Store customer payment
                CustomerPayment::create([
                    'customer_id' => $request->customer_id,
                    'warehouse_id' => $request->warehouse_id,
                    'sales_id' => $request->sales_id,
                    'amount' => $amount,
                    'date' => $request->date,
                    'reference_no' => $request->reference_no,
                    'paid_by' => $request->paid_by,
                    'pcc_no' => $request->pcc_no,
                    'pcc_holder' => $request->pcc_holder,
                    'phone' => $request->phone,
                    'cheque_no' => $request->cheque_no,
                    'mobile_banking' => $request->mobile_banking,
                    'attachment' => $request->attachment,
                    'note' => $request->note,
                    'status' => 1,
                    'created_by' => auth()->id(),
                ]);
            });

            // Redirect section
            if ($request->from_customer_panel == 'yes') {
                return redirect()->back()->with('success', 'Payment successfully!');
            }

            $id = $request->sales_id;

            $redirectUrl = 'admin/sales/list';

            if ($request->filled('warehouse_id_filter')) {
                $redirectUrl = 'admin/sales/warehouse/' . $request->warehouse_id_filter;
            } elseif ($request->filled('reseller_id_filter')) {
                $redirectUrl = 'admin/sales/resellersales/' . $request->reseller_id_filter;
            }

            $params = [];

            if ($request->filled('page')) {
                $params['page'] = $request->page;
            }

            if ($request->filled('search_keyword')) {
                $params['keyword'] = $request->search_keyword;
            }

            if ($request->filled('shop_filter')) {
                $params['shop'] = $request->shop_filter;
            }

            if ($request->filled('per_page_filter')) {
                $params['per_page'] = $request->per_page_filter;
            }

            $params['updated_id'] = $id;

            $redirectUrl .= '?' . http_build_query($params);

            return redirect($redirectUrl)->with('success', 'Payment successfully!');

        } catch (\Exception $e) {

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function sales_histroy(Request $request)
    {
        $result =  CustomerPayment::where('sales_id', $request->id)->with('payment_by')->get();
        $view = view('admin.pages.sales.payment-histroy', compact('result'))->render();
        return response()->json(['html' => $view]);
    }
    public function sale_session_destroy(Request $request)
    {
        $request->session()->forget('order_warehouse_customer');
        $request->session()->forget('cart_product_list');
        return back()->with('info', 'Session Clear Successfully!');
    }
    public function update_sale_session_destroy(Request $request)
    {
        $request->session()->forget('update_cart_product_list');
        return back()->with('info', 'Session Clear Successfully!');
    }
    public function change_order_status(Request $request)
    {
        DB::beginTransaction();

        try {
            $productOrder = ProductOrder::findOrFail($request->order_id);
            $order_items = ProductOrderItem::where('product_order_id', $request->order_id)->get();

            if ($request->order_status == 0) {
                foreach ($order_items as $item) {
                    $productPrice = ProductPrice::where('product_id', $item->product_id)
                        ->where('warehouse_id', $item->warehouse_id)
                        ->first();

                    if ($item->product_type == '3') {
                        $comboProducts = ComboProduct::where('combo_product_id', $item->product_id)->get();
                        foreach ($comboProducts as $comboProduct) {
                            ProductPrice::where('product_id', $comboProduct->product_id)
                                ->where('warehouse_id', $item->warehouse_id)
                                ->increment('quantity', $item->quantity);
                        }
                    } else {
                        ProductPrice::where('product_id', $item->product_id)
                            ->where('warehouse_id', $item->warehouse_id)
                            ->increment('quantity', $item->quantity);
                    }
                }
            }

            // Update order status
            $productOrder->update([
                'order_status' => $request->order_status,
                'updated_by' => Auth::user()->id
            ]);

            DB::commit();

            return back()->with('success', 'Change Order Status Successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to update order status: ' . $e->getMessage());
        }
    }
    public function sales_orderaddressmodal(Request $request)
    {

        $page = $request->page;
        $keyword = $request->keyword;
        $per_page_filter = $request->per_page_filter;
        $shop_filter = $request->shop_filter;
        $warehouse_id_filter = $request->warehouse_id_filter;
        $reseller_id_filter = $request->reseller_id_filter;
        $result = ProductOrder::with(['order_items' => function ($query) {
            $query->orderBy('id', 'DESC');
        }, 'user', 'area', 'district', 'warehouse', 'customer'])->findOrFail($request->id);

        $districts = District::orderBy('district_name', 'ASC')->get();

        $shippingAreas = Area::where('district_id', $result->district_id)->orderBy('name', 'ASC')->get();
        $billingAreas = collect();
        if ($result->billing_district_id) {
            $billingAreas = Area::where('district_id', $result->billing_district_id)->orderBy('name', 'ASC')->get();
        }

        $view = view('admin.pages.sales.show-addresseditmodal', compact('result', 'districts', 'shippingAreas', 'billingAreas', 'page', 'keyword', 'per_page_filter', 'shop_filter', 'warehouse_id_filter', 'reseller_id_filter'))->render();
        return response()->json(['html' => $view]);
    }
    public function orderaddressupdate(Request $request, $id)
    {
        $product_order = [];


        if ($request->same_as) {

            $product_order = [
                'district_id' => $request->district_id,
                'area_id' => $request->area_id,
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'address' => $request->address,

                'billing_district_id' => $request->district_id,
                'billing_area_id' => $request->area_id,
                'billing_name' => $request->name,
                'billing_phone' => $request->phone,
                'billing_email' => $request->email,
                'billing_address' => $request->address,
            ];
        } else {

            $product_order = [
                'district_id' => $request->district_id,
                'area_id' => $request->area_id,
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'address' => $request->address,

                'billing_district_id' => $request->billing_district_id,
                'billing_area_id' => $request->billing_area_id,
                'billing_name' => $request->billing_name,
                'billing_phone' => $request->billing_phone,
                'billing_email' => $request->billing_email,
                'billing_address' => $request->billing_address,
            ];
        }

        // return $product_order;

        $productOrder = ProductOrder::findOrFail($id);
        $productOrder->update($product_order);
        //if($productOrder){
        //
        // } else {


        $id = $request->id;
        $redirectUrl = 'admin/sales/list';
        if ($request->has('warehouse_id_filter') && $request->warehouse_id_filter) {
            $redirectUrl = url('admin/sales/warehouse/' . $request->warehouse_id_filter);
        } elseif ($request->has('reseller_id_filter') && $request->reseller_id_filter) {
            $redirectUrl = url('admin/sales/resellersales/' . $request->reseller_id_filter);
        }
        $params = [];
        if ($request->has('page') && $request->page) {
            $params['page'] = $request->page;
        }
        if ($request->has('keyword') && $request->keyword) {
            $params['keyword'] = $request->keyword;
        }
        if ($request->has('per_page_filter') && $request->per_page_filter) {
            $params['per_page'] = $request->per_page_filter;
        }
        if ($request->has('shop_filter') && $request->shop_filter) {
            $params['shop'] = $request->shop_filter;
        }
        $params['updated_id'] = $id;

        $redirectUrl .= '?' . http_build_query($params);

        return redirect($redirectUrl)->with('success', 'Order Info & Address Updated Successfully!!!');
        //}
    }
}
