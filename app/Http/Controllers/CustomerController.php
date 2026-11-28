<?php

namespace App\Http\Controllers;

use App\Exports\CustomerBalanceReportExport;
use App\Exports\CustomerReturnReportExport;
use App\Exports\CustomerSalesReportExport;
use App\Exports\CustomerProductReportExport;
use App\Exports\WholesaleCustomerBalanceReportExport;
use App\Models\Area;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\CustomerPayment;
use App\Models\CustomerPoint;
use App\Models\District;
use App\Models\Division;
use App\Models\ProductOrder;
use App\Models\ProductReturn;
use App\Models\Quotation;
use App\Models\Warehouse;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\ProductOrderItem;
use App\Models\TaxRate;
use App\Models\WholesaleCustomerPaymentHistory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use PDF;

class CustomerController extends Controller
{
    function __construct()
    {
        //permission for customers
        $this->middleware('permission:customers-list|customers-create|customers-edit|customers-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:customers-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:customers-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:customers-delete', ['only' => ['destroy']]);

        //permission for customers points
        $this->middleware('permission:customer-points', ['only' => ['getAllCustomersPoints']]);
    }
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;

        $customers_query = Customer::query();

        if ($request->customer_id) {
            $customers_query->where('id', $request->customer_id);
        }
        if ($request->name && $request->customer_id == null) {
            $customers_query->where('name', 'LIKE', '%' . $request->name . '%');
        }
        if ($request->email) {
            $customers_query->where('email', $request->email);
        }
        if ($request->phone) {
            $customers_query->where('phone', $request->phone);
        }

        $customers = $customers_query->where('name', '!=', '')
            ->withCount(['product_orders', 'customer_payment'])
            ->orderBy('name', 'ASC')
            ->paginate($per_page)
            ->withQueryString();

        $districts = District::orderBy('district_name', 'ASC')->get();

        return view('admin.pages.people.customer.index', compact('customers', 'districts'));
    }

    // public function getDistrictsByDivision(Request $request){
    //     $data=$request->all();
    //     $districts=DB::table('districts')
    //     ->where('districts.division_id','=',$data['division'])
    //     ->select('id','district_name')
    //     ->get();
    //     return Response::json($districts);
    // }


    public function create()
    {
        //
    }


    public function store(Request $request, Customer $customer)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers',
            'address' => 'required',
            'district_id' => 'required',
            'area_id' => 'nullable|integer',
        ]);

        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id ?? null,
            'zip' => $request->zip ?? null,
        ];
        
        $customerData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // 'customer_details' => $customer_details
        ];

        // $customer->save();

        $created_customer = Customer::create($customerData);
        $created_customer->customer_address()->create($customer_details);

        $message = 'Customer Added Successfully';

        if ($request->ajax()) {
            Session::flash('success', $message);
            return response()->json([
                'success' => true,
            ]);
        }

        return redirect()->route('admin.customers.index')->with('success', $message);
    }


    public function show(Request $request, $id)
    {
        $result = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
            ->findOrFail($request->id);
        $customer_point_earn = CustomerPoint::where('customer_id', $request->id)->sum('earned_point');
        $customer_point_use = CustomerPoint::where('customer_id', $request->id)->sum('used_point');
        //return $customer_point;

        $hide_edit = $request->hide_edit;
        $view = view('admin.pages.people.customer.customer-details', compact('result', 'customer_point_earn', 'customer_point_use', 'hide_edit'))->render();
        return response()->json(['html' => $view]);
    }

    public function getCustomerDetails(Request $request, $id)
    {
        $result = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
            ->findOrFail($request->id);
        $view = view('admin.pages.pos.customer-details', compact('result'))->render();
        return response()->json(['html' => $view]);

    }

    public function getCustomerView(Request $request, $id)
    {
        $result = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
            ->findOrFail($request->id);
        $customer_point_earn = CustomerPoint::where('customer_id', $request->id)->sum('earned_point');
        $customer_point_use = CustomerPoint::where('customer_id', $request->id)->sum('used_point');
        $view = view('admin.pages.pos.customer-view', compact('result', 'customer_point_earn', 'customer_point_use'))->render();
        return response()->json(['html' => $view]);
    }

    public function edit(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();

            $view = view('admin.pages.people.customer.updateform', compact('customer', 'districts'))->render();
            return response()->json(['html' => $view]);
        }
    }


    public function update(Request $request, $id)
    {
        // return $request->all();
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers,phone,' . $id,
            'address' => 'required',
            'district_id' => 'required',
            'area_id' => 'nullable|integer',
        ]);
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id ?? null,
            'zip' => $request->zip ?? null,
        ];

        $customerData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ];

        // $customer->save();

        $customer = Customer::find($id);
        $customer->update($customerData);
        $customer_address = CustomerAddress::where('customer_id', $id)->first();
        if ($customer_address) {
            CustomerAddress::where('customer_id', $id)->update($customer_details);
        } else {
            $customer->customer_address()->create($customer_details);
        }

        $message = 'Customer Updated Successfully!';

        if ($request->ajax()) {
            Session::flash('info', $message);
            return response()->json([
                'success' => true,
            ]);
        }

        return redirect()->route('admin.customers.index')->with('info', $message);
    }

    public function destroy($id)
    {
        // $customer = Customer::findOrFail($id);
        $customer_payment = CustomerPayment::where('customer_id', $id)->first();
        $sale = ProductOrder::where('customer_id', $id)->first();
        if ($sale || $customer_payment) {
            return redirect()->back()->with('error', 'Action failed! customer have sales!');
        } else {
            Customer::destroy($id);
            return redirect()->back()->with('error', 'Customer Deleted successfully!');
        }
    }
    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        Customer::findOrFail($request->customer_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'Customer Status change successfully');
    }
    public function getAllDetails(int $id, Request $request)
    {
        
        $reportData = $this->prepareCustomerReportData($request, $id);
        return view('admin.pages.people.customer.all-details', $reportData);
    
       
    }

    public function salesReport(Request $request)
    {
        $reportData = $this->prepareCustomerReportData($request, $request->customer_id);
        return view('admin.pages.people.customer.all-details', $reportData);
    }

    public function returnReport(Request $request)
    {
        $reportData = $this->prepareCustomerReportData($request, $request->customer_id);
        return view('admin.pages.people.customer.all-details', $reportData);
    }
    private function prepareCustomerReportData(Request $request, int $id)
    {
        $customer = Customer::findOrFail($id);

        // Extract global filter params (fallback chain for compatibility)
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $warehouse_id = $request->warehouse_id;
        $balance_warehouse = $request->balance_warehouse;

        // ===== OVERALL (unfiltered) data for cards and table footers =====
        $overallSalesQuery = ProductOrder::where('customer_id', $id)
            ->where('order_status', '!=', 0);
        $overallPaymentQuery = CustomerPayment::with('order')
            ->where('customer_id', $id)
            ->whereNull('deleted_at')
            ->where(function ($query) {
                $query->whereHas('order', function ($q) {
                    $q->where('warehouse_id', 1);
                })->orWhere(function ($q) {
                    $q->where('wholesale_payment', 0)
                      ->whereNull('wholesale_customer_payment_id');
                });
            })
            ->whereHas('order', function ($q) {
                $q->where('order_status', '!=', 0);
            });
        $overallReturnQuery = ProductReturn::where('customer_id', $id)->where('deleted_at', null);

        $overallSales = (clone $overallSalesQuery)->latest()->get();
        $overallReturns = (clone $overallReturnQuery)->where(function ($q) {
            $q->whereNull('order_id')
              ->orWhereHas('order', fn($oq) => $oq->where('order_status', '!=', 0));
        })->with('order', 'warehouse')->latest()->get();
        $overallReturnsWithoutOrder = (clone $overallReturnQuery)->whereNull('order_id')->with('product_return_item')->latest()->get();
        $overallPaymentsWithoutOrder = (clone $overallPaymentQuery)->whereNull('sales_id')->latest()->get();
        $overallWholesalePayments = WholesaleCustomerPaymentHistory::where('customer_id', $id)->latest()->get();

        // Overall totals for tfoot (Sales)
        $data['overall_sales_grand_qty'] = $overallSales->sum('total_qty');
        $data['overall_sales_total'] = $overallSales->sum('grand_total');
        $data['overall_sales_paid'] = 0;
        $data['overall_sales_due'] = 0;
        foreach ($overallSales as $s) {
            $data['overall_sales_paid'] += $s->paid;
            $data['overall_sales_due'] += $s->due;
        }

        // Overall totals for tfoot (Return)
        $data['overall_return_qty'] = $overallReturns->sum('total_qty');
        $data['overall_return_amount'] = $overallReturns->sum('total_amount');

        // Overall totals for tfoot (Payment)
        $data['overall_wholesale_payment_total'] = $overallWholesalePayments->sum('amount');

        // Overall balance totals (for Balance tab tfoot)
        $overallSalesWithRelations = ProductOrder::where('customer_id', $id)->where('order_status', '!=', 0)
            ->with([
                'product_return' => function ($q) {
                    $q->groupBy('order_id')->selectRaw('order_id, sum(total_amount) as order_return_amount');
                }
            ])->latest()->get();

        $data['overall_bal_sales_full'] = 0;
        $data['overall_bal_payment'] = 0;
        $data['overall_bal_return'] = 0;
        foreach ($overallSalesWithRelations as $s) {
            $return = $s->product_return ? $s->product_return->order_return_amount : 0;
            $data['overall_bal_sales_full'] += $s->grand_total + $return;
            $data['overall_bal_return'] += $return;
        }
        $data['overall_bal_return'] += (clone $overallReturnQuery)->whereNull('order_id')->sum('total_amount');
        $data['overall_bal_payment'] = (clone $overallPaymentQuery)->sum('amount') + $data['overall_wholesale_payment_total'];

        // Opening balance (balance before start_date)
        $data['opening_balance'] = 0;
        if ($start_date) {
            // Sales before start_date (without individual payments)
            $salesBefore = ProductOrder::where('customer_id', $id)->where('order_status', '!=', 0)
                ->where('order_date', '<', $start_date)->latest()->get();

            foreach ($salesBefore as $s) {
                $data['opening_balance'] += $s->grand_total;
            }

            // Unlinked returns before start_date
            $data['opening_balance'] -= ProductReturn::where('customer_id', $id)->whereNull('order_id')
                ->where('return_date', '<', $start_date)->sum('total_amount');

            // All payments before start_date (wholesale + individual)
            $data['opening_balance'] -= CustomerPayment::where('customer_id', $id)
                ->where('date', '<', $start_date)->where('deleted_at', null)->sum('amount');
        }

        // Summary Cards (overall, unfiltered)
        $data['total_sales'] = $overallSales->count();
        $data['total_amount'] = $overallSales->sum('grand_total');
        $data['total_return'] = (clone $overallReturnQuery)->count();
        $data['total_unlinked_return_amount'] = (clone $overallReturnQuery)->whereNull('order_id')->sum('total_amount');
        $data['net_sales_amount'] = $data['total_amount'] - $data['total_unlinked_return_amount'];
        $data['total_payment_amount'] = (clone $overallPaymentQuery)->sum('amount') + $overallWholesalePayments->sum('amount');
        $data['due_amount'] = $data['net_sales_amount'] - $data['total_payment_amount'];
        $data['total_quotations'] = Quotation::where('customer_id', $id)->count();

        // ===== FILTERED data for table rows =====
        // Sales
        $salesQuery = ProductOrder::where('customer_id', $id)
            ->with([
                'product_return' => function ($q) {
                    $q->groupBy('order_id')->selectRaw('order_id, sum(total_amount) as order_return_amount');
                },
                'customer_payment' => function ($q) {
                    $q->whereNull('wholesale_customer_payment_id')
                      ->groupBy('sales_id')->selectRaw('sales_id, sum(amount) as order_payment_amount');
                },
                'warehouse',
                'user'
            ])
            ->withFilters($start_date, $end_date, $warehouse_id, $request->web_id, $request->traffic_source, $request->note_text, $request->order_status);

        $data['sales'] = $salesQuery->latest()->get();
        if ($request->order_status === null) {
            $data['sales'] = $data['sales']->where('order_status', '!=', 0);
        }

        // Returns
        $returnQuery = ProductReturn::where('customer_id', $id)->where('deleted_at', null)
            ->when($start_date, fn($q) => $q->where('return_date', '>=', $start_date))
            ->when($end_date, fn($q) => $q->where('return_date', '<=', $end_date))
            ->when($warehouse_id, fn($q) => $q->where('warehouse_id', $warehouse_id));

        $data['return'] = (clone $returnQuery)->where(function ($q) {
            $q->whereNull('order_id')
              ->orWhereHas('order', fn($oq) => $oq->where('order_status', '!=', 0));
        })->with(['order' => function ($query) {
            $query->where('order_status', '!=', 0);
        }, 'warehouse'])->latest()->get();
        $data['return_without_order_id'] = (clone $returnQuery)->whereNull('order_id')->with('product_return_item')->latest()->get();

        // Payments
        $paymentQuery = CustomerPayment::where('customer_id', $id)->where('deleted_at', null)->whereNull('wholesale_customer_payment_id')
            ->when($start_date, fn($q) => $q->where('date', '>=', $start_date))
            ->when($end_date, fn($q) => $q->where('date', '<=', $end_date));

        if ($warehouse_id) {
            $paymentQuery->where(function ($q) use ($warehouse_id) {
                $q->whereHas('order', fn($sq) => $sq->where('warehouse_id', $warehouse_id));
            });
        }

        $data['payment_without_order_id'] = (clone $paymentQuery)->whereNull('sales_id')->latest()->get();
        $data['all_payments'] = (clone $paymentQuery)->latest()->get();
        $data['wholesale_payments'] = WholesaleCustomerPaymentHistory::where('customer_id', $id)
            ->when($start_date, fn($q) => $q->where('date', '>=', $start_date))
            ->when($end_date, fn($q) => $q->where('date', '<=', $end_date))
            ->when($warehouse_id, function ($q) use ($warehouse_id) {
                $q->whereHas('customer_payments.order', fn($sq) => $sq->where('warehouse_id', $warehouse_id));
            })->latest()->get();

        $data['warehouse'] = Warehouse::orderBy('id', "ASC")->get();

        return [
            'data' => $data,
            'customer' => $customer
        ];
    }

    public function paymentInvoice(int $id)
    {
        $payment = WholesaleCustomerPaymentHistory::with([
            'customer' => function ($q) {
                $q->with('customer_address');
            },
            'user'
        ])->where('id', $id)->first();
        if (!$payment) {
            abort(404, 'Payment not found');
        }
        $pdf = PDF::loadView('admin.pages.people.customer.payment-invoice', compact('payment'));
        return $pdf->download('Customer-Payment-Invoice.pdf');
    }

    //customer sales edit

    public function editDetails(Request $request, $id)
    {
        // return 'hi';
        $customer = Customer::find($id);

        $product_orders = ProductOrder::with('order_items', 'warehouse')->where('id', $id)->first();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $district = District::orderBy('id', 'ASC')->get();
        $order_district_id = ProductOrder::where('id', $id)->pluck('district_id')->first();
        $order_district_area = Area::where('district_id', $order_district_id)->orderBy('name', 'ASC')->get();

        if (Session::has('update_cart_product_list')) {
            $request->session()->forget('update_cart_product_list');
        }


        foreach ($product_orders->order_items as $item) {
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
                "unit_discount" => $item->unit_discount,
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

        return view('admin.pages.people.customer.edit_sale_details', compact('product_orders', 'taxes', 'district', 'order_district_area', 'customer'));
    }


    // sales details update
    public function updateDetails(Request $request, $id)
    {
        // return 'all ok';
        //print_r($request);exit;
        $customer = Customer::find($id);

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
                'sub_total' => $sub_total + $shipping,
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

            //     return redirect()->route('admin.customer.sales_report', ['id' => $id])
            // ->with('success', 'Product Sale Updated Successfully!!!');
            return redirect()->route('admin.customer.sales_report', ['customer_id' => $request->customer_id])->with('success', 'Product Sale Updated Successfully!!!');
        } else {
            $request->session()->forget('update_cart_product_list');

            return redirect()->back()->with('error', 'Plese add minimum one items !!!');
        }

    }





    public function getDistrict(Request $request)
    {
        if ($request->ajax()) {
            $division_id = $request->division_id;

            $data['districts'] = District::where('division_id', $division_id)->get();
            return response()->json($data);
        }
    }
    public function getallDistrict(Request $request)
    {
        if ($request->ajax()) {
            $data['districts'] = District::where('status', 1)->get();
            return response()->json($data);
        }
    }

    public function getArea(Request $request)
    {
        if ($request->ajax()) {
            $district_id = $request->district_id;

            $data['area'] = Area::where('district_id', $district_id)->get();
            return response()->json($data);
        }
    }


    public function storeFromSale(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers,phone',
            'address' => 'required',
            'district_id' => 'required',
            'area_id' => 'nullable|integer',
        ]);
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id,
            'zip' => $request->zip,
        ];

        $customerData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // 'customer_details' => $customer_details
        ];

        // $customer->save();
        // if ($validate) {
        //     return redirect()->back();
        // }else{

        // }
        $created_customer = Customer::create($customerData);
        $created_customer->customer_address()->create($customer_details);
        // return response()->json($created_customer->id);
        $customers = Customer::orderBy('id', 'DESC')->get();
        $customer_id = $created_customer->id;
        $view = view('admin.pages.people.customer.updatelist', compact('customers', 'customer_id'))->render();
        return response()->json(['html' => $view]);
    }

    public function editStoreFromSale(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();

            $view = view('admin.pages.people.customer.updateformsale', compact('customer', 'districts'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function updateStoreFromSale(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers,phone,' . $request->id,
            'address' => 'required',
            'district_id' => 'required',
            'area_id' => 'nullable|integer',
        ]);
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'district_id' => $request->district_id,
            'area_id' => $request->area_id,
            'zip' => $request->zip,
        ];

        $customerData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
        ];
        if (!empty($request->password)) {
            $customerData['password'] = Hash::make($request->password);
        }

        // $customer->save();


        $customer = Customer::find($request->id);
        $customer->update($customerData);
        $customer_address = CustomerAddress::where('customer_id', $request->id)->first();
        if ($customer_address) {
            CustomerAddress::where('customer_id', $request->id)->update($customer_details);
        } else {
            $customer->customer_address()->create($customer_details);
        }

        // Logic to update session with customer and shipping charge
        $district_id = $request->district_id;
        $posCache = app(\App\Services\Pos\PosCacheService::class);
        $cachedWh = $posCache->getWarehouseCustomer();
        $warehouse_id = (int) ($request->warehouse_id ?: ($cachedWh['warehouse_id'] ?? 1));
        $web_id = (int) ($request->web_id ?: ($cachedWh['web_id'] ?? 0));
        $sub_total = $request->filled('sub_total_amount') ? (float) $request->sub_total_amount : null;
        // Warehouse 1 calculates the charge from the settings of web_id 1, 2 or 3.
        // A sub total at or above the free shipping threshold is charged 0.
        $charge = app(\App\Services\Pos\ShippingChargeService::class)->calculate(
            $warehouse_id,
            $district_id ? (int) $district_id : null,
            $web_id,
            $sub_total
        );
        $posCache->setWarehouseCustomer([
            'warehouse_id' => $warehouse_id,
            'customer_id' => $request->id,
            'shipping_charge' => $charge
        ]);

        $customers = Customer::where('status', 1)->get();
        $customer_id = $request->id;
        $view = view('admin.pages.people.customer.updatelist', compact('customers', 'customer_id'))->render();
        return response()->json([
            'html' => $view,
            'customer_name' => $customer->name . ' -- ' . $customer->phone,
            'customer_id' => $customer->id
        ]);
    }
    public function storeFromPos(Request $request)
    {
        //return $request->all();
        $this->validate($request, [
            'name' => 'required',
            'phone' => 'required|unique:customers',
        ]);
        $customer_details = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'district_id' => $request->district,
            'area_id' => $request->area
        ];

        $customerData = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make('12345'),
        ];

        $created_customer = Customer::create($customerData);
        $customer_id = $created_customer->id;
        $created_customer->customer_address()->create($customer_details);

        // Logic to update session with customer and shipping charge
        $district_id = $request->district;
        $posCache = app(\App\Services\Pos\PosCacheService::class);
        $cachedWh = $posCache->getWarehouseCustomer();
        $warehouse_id = (int) ($request->warehouse_id ?: ($cachedWh['warehouse_id'] ?? 1));
        $web_id = (int) ($request->web_id ?: ($cachedWh['web_id'] ?? 0));
        $sub_total = $request->filled('sub_total_amount') ? (float) $request->sub_total_amount : null;
        // Warehouse 1 calculates the charge from the settings of web_id 1, 2 or 3.
        // A sub total at or above the free shipping threshold is charged 0.
        $charge = app(\App\Services\Pos\ShippingChargeService::class)->calculate(
            $warehouse_id,
            $district_id ? (int) $district_id : null,
            $web_id,
            $sub_total
        );
        $posCache->setWarehouseCustomer([
            'warehouse_id' => $warehouse_id,
            'customer_id' => $customer_id,
            'shipping_charge' => $charge
        ]);

        return response()->json([
            'customer_id' => $customer_id,
            'customer_name' => $created_customer->name . ' -- ' . $created_customer->phone,
            'district_id' => $district_id,
            'area_id' => $request->area,
        ]);
    }
    public function editStoreFromPos(request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer = Customer::with('customer_address', 'customer_address.division', 'customer_address.district', 'customer_address.area')
                ->findOrFail($id);
            $districts = District::orderBy('district_name', 'ASC')->get();
            $areas = [];
            if ($customer->customer_address && $customer->customer_address->district_id) {
                $areas = \App\Models\Area::where('district_id', $customer->customer_address->district_id)->get();
            }

            $view = view('admin.pages.pos.customer-edit-form', compact('customer', 'districts', 'areas'))->render();
            return response()->json(['html' => $view]);
        }
    }
    public function salesPDF(Request $request, $id)
    {
        $reportData = $this->prepareCustomerReportData($request, $id);
        $data = $reportData['data'];

        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.customer.salesPDF', $data);
        return $pdf->download('Customer-Sales-Report.pdf');
    }

    public function salesXLXS(Request $request, $id)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $reportData = $this->prepareCustomerReportData($request, $id);
        $customer = Customer::findOrFail($id);
        $fileName = $customer->name . "-Sales-Report";
        $exl = Excel::download(new CustomerSalesReportExport($reportData['data'],$customer, $start_date, $end_date), $fileName . ".xlsx");
        ob_end_clean();
        return $exl;
    }
    public function returnPDF(Request $request, $id)
    {
        $reportData = $this->prepareCustomerReportData($request, $id);
        $data = $reportData['data'];

        view()->share('data', $data);
        $pdf = PDF::loadView('admin.pages.people.customer.returnPDF', $data);
        return $pdf->download('Customer-Return-Report.pdf');
    }

    public function returnXLXS(Request $request, $id)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $reportData = $this->prepareCustomerReportData($request, $id);
        $customer = Customer::findOrFail($id);
        $fileName = $customer->name . "-Return-Report";
        $exl = Excel::download(new CustomerReturnReportExport($reportData['data'],$customer, $start_date, $end_date), $fileName . ".xlsx");
        ob_end_clean();
        return $exl;
    }

    public function balancePDF(Request $request, $id)
{
      $start_date = $request->start_date;
     $end_date = $request->end_date;
    $reportData = $this->prepareCustomerReportData($request,$id);

    

    $customer = Customer::findOrFail($id);
    $data = $reportData['data'];

    // Match legacy view expectations
    $data['customer_payment'] = $data['sales'];

    $view = 'admin.pages.people.customer.balancePDF';

    $pdf = PDF::loadView($view, compact('data', 'customer', 'start_date', 'end_date'));

    return $pdf->download('Customer-Balance-Report.pdf');
}

public function balanceXLXS(Request $request, $id)
{
    $start_date = $request->start_date;
    $end_date = $request->end_date;

    $reportData = $this->prepareCustomerReportData($request, $id);
    $customer = Customer::findOrFail($id);

    $data = $reportData['data'];

    $export = new CustomerBalanceReportExport(
        $data,
        $customer,
        $start_date,
        $end_date
    );

    $fileName = "{$customer->name}-Balance-Report.xlsx";

    return Excel::download($export, $fileName);
}
    public function getAllCustomersPoints(Request $request)
    {
        $per_page = $request->input('per_page', 50);
        $search = $request->input('search');

        $query = CustomerPoint::with(['customers', 'product_orders']);

        if ($search) {
            $query->whereHas('customers', function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('email', 'LIKE', '%' . $search . '%')
                  ->orWhere('phone', 'LIKE', '%' . $search . '%');
            });
        }

        $customerpoints = $query->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();
        $districts = District::orderBy('district_name', 'ASC')->get();
        return view('admin.pages.people.customer.pointslist', compact('customerpoints', 'districts'));
    }


    public function search_people_for_customer(Request $request)
    {
        $peoples = [];
        $search_result = $request->term;


        $peoples = Customer::select("id", "name", "phone", "email")
            ->where('status', 1)
            ->where(function($q) use ($search_result) {
                $q->where('name', 'LIKE', "%" . $search_result . "%")
                  ->orWhere('phone', 'LIKE', "%" . $search_result . "%")
                  ->orWhere('email', 'LIKE', "%" . $search_result . "%");
            })
            ->take(20)
            ->get();

        // return ($peoples);
        if (!$peoples->isEmpty()) {
            $total_items = count($peoples);
            foreach ($peoples as $product) {
                $display = $product->name;
                if ($product->phone || $product->email) {
                    $extra = implode(' - ', array_filter([$product->phone, $product->email]));
                    $display .= " ($extra)";
                }
                $results[] = array('value' => $product->name, 'label' => $display, 'data' => $product->id, 'total_item' => $total_items);
            }
            return response()->json($results);
        } else {
            $msg = "People Not Found!";
            $results[] = array('value' => $msg, 'data' => 0, 'total_item' => 0);
            return response()->json($results);
        }
    }

    public function getProductReport(Request $request, $id)
    {
        $categories = Category::orderby('name', 'ASC')->get();
        $warehouse = Warehouse::orderby('name', 'ASC')->get();
        $brand = Brand::orderby('brand_name', 'ASC')->get();

        $keyword = $request->keyword;
        $order_status = $request->order_status;
        $payment_status = $request->payment_status;
        $sort_by = $request->sort_by;
        $per_page = $request->get('per_page') ?: 100;

        $customer = Customer::find($id);

        $data = $this->prepareProductReportQuery($request, $id)->paginate($per_page)->withQueryString();

        return view('admin.pages.people.customer.product-report', compact(
            'data',
            'categories',
            'warehouse',
            'brand',
            'customer',
            'keyword',
            'order_status',
            'payment_status',
            'sort_by',
            'per_page'
        ));
    }

    public function getProductReportExcel(Request $request, $id)
    {
        $data = $this->prepareProductReportQuery($request, $id)->get();
        return Excel::download(new CustomerProductReportExport($data), 'Customer-Product-Report.xlsx');
    }

    private function prepareProductReportQuery(Request $request, $id)
    {
        $start_date = $request->start_date ?? '2023-01-01';
        $end_date = $request->end_date ?? Carbon::today()->toDateString();
        $keyword = $request->keyword;
        $order_status = $request->order_status;
        $payment_status = $request->payment_status;
        $sort_by = $request->sort_by;

        $query = ProductOrderItem::join('product_orders', 'product_order_items.product_order_id', '=', 'product_orders.id')
            ->leftJoin('brands', 'product_order_items.brand_id', '=', 'brands.id')
            ->join('warehouses', 'product_order_items.warehouse_id', '=', 'warehouses.id')
            ->where('product_orders.customer_id', $id)
            ->whereBetween('product_orders.order_date', [$start_date, $end_date]);

        // Standard Filter status logic
        if ($order_status !== null && $order_status !== '') {
            $query->where('product_orders.order_status', $order_status);
        } else {
            $query->where('product_orders.order_status', '!=', 0);
        }

        if ($payment_status !== null && $payment_status !== '') {
            $query->where('product_orders.payment_status', $payment_status);
        }

        if ($keyword) {
            $query->where('product_order_items.product_name', 'like', "%$keyword%");
        }

        if ($request->product_id) {
            $query->where('product_order_items.product_id', $request->product_id);
        }

        if ($request->category_id) {
            $query->whereHas('product.categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }

        if ($request->brand_id) {
            $query->where('product_order_items.brand_id', $request->brand_id);
        }

        if ($request->warehouse_id) {
            $query->where('product_order_items.warehouse_id', $request->warehouse_id);
        }

        $query->select(
            'product_order_items.product_name',
            'product_order_items.product_sku',
            'product_order_items.product_id',
            DB::raw('SUM(product_order_items.quantity) as total_quantity'),
            DB::raw("(SELECT GROUP_CONCAT(name SEPARATOR ', ') FROM categories JOIN category_product ON categories.id = category_product.category_id WHERE category_product.product_id = product_order_items.product_id) as category_name"),
            'brands.brand_name',
            'warehouses.name as warehouse_name',
            DB::raw('MAX(product_orders.order_status) as order_status'),
            DB::raw('MAX(product_orders.payment_status) as payment_status'),
            DB::raw('MAX(product_orders.order_date) as order_date')
        )
            ->groupBy('product_order_items.product_id')
            ->where('product_order_items.quantity', '>', 0);

        // Sorting logic
        if ($sort_by == 'name_asc') {
            $query->orderBy('product_order_items.product_name', 'ASC');
        } elseif ($sort_by == 'name_desc') {
            $query->orderBy('product_order_items.product_name', 'DESC');
        } elseif ($sort_by == 'qty_asc') {
            $query->orderBy('total_quantity', 'ASC');
        } elseif ($sort_by == 'qty_desc') {
            $query->orderBy('total_quantity', 'DESC');
        } elseif ($sort_by == 'brand_asc') {
            $query->orderBy('brands.brand_name', 'ASC');
        } elseif ($sort_by == 'brand_desc') {
            $query->orderBy('brands.brand_name', 'DESC');
        } else {
            $query->orderBy('total_quantity', 'DESC'); // Default sorting to highest quantity
        }

        return $query;
    }



}