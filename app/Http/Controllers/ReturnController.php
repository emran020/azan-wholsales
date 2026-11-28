<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\ProductPrice;
use Illuminate\Support\Facades\DB;
use App\Models\ProductReturn;
use App\Models\TaxRate;
use App\Models\Warehouse;
use App\Models\ComboProduct;
use App\Models\CustomerPayment;
use App\Services\RecordLockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ReturnController extends Controller
{
    function __construct()
    {
        // Middleware permissions for returns
        $this->middleware('permission:returns-list|returns-create|returns-edit|returns-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:returns-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:returns-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:returns-delete', ['only' => ['destroy']]);

        // Middleware permissions for return single product
        $this->middleware('permission:return-product', ['only' => ['return_product']]);
    }
    public function index(Request $request)
    {
        $warehouses = Warehouse::all();
        $customers = Customer::orderBy('name', 'ASC')->get();
        $per_page = $request->per_page ?? 10;

        $returns_query = ProductReturn::with('product_return_item', 'order', 'customer', 'warehouse', 'user');

        if ($request->keyword) {
            $returns_query->where('order_id', 'LIKE', "%" . $request->keyword . '%');
        }
        if ($request->warehouse_id) {
            $returns_query->where('warehouse_id',  $request->warehouse_id);
        }

        if ($request->start_date) {
            $returns_query->where('return_date', '>=', $request->start_date);
        }
        if ($request->start_date) {
            $returns_query->where('return_date', '<=', $request->end_date);
        }
        $returns =   $returns_query->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        return view('admin.pages.returns.index', compact(
            'returns',
            'customers',
            'warehouses',
        ));
    }
    public function getDataByWarehouse($warehouse_id)
    {

        $warehouses = Warehouse::all();
        $customers = Customer::orderBy('name', 'ASC')->get();

        $returns = ProductReturn::with('product_return_item', 'order', 'customer', 'warehouse', 'user')
            ->orderBy('id', 'DESC')
            ->where('warehouse_id', $warehouse_id)
            ->get();

        return view('admin.pages.returns.index', compact(
            'returns',
            'customers',
            'warehouses',
        ));
    }


    public function create(Request $request)
    {

        return response()->make(
            'Old Route, please use new route:
        <a href="' . route('admin.sales.return.invoice') . '">
            Go to new route
        </a>',
            410
        );
        $request->session()->forget('product_order_data');

        $billers = Auth::user();

        // $warehouses = Warehouse::all();
        // $customers = Customer::orderBy('name', 'ASC')->get();


        return view('admin.pages.returns.add', compact('billers'));
    }

    public function return_product(Request $request)
    {
        $billers = Auth::user();
        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();
        $customers = Customer::orderBy('name', 'ASC')->get();
        $products = Product::orderBy('name', 'ASC')->get();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();

        return view('admin.pages.returns.add_return_product', compact('billers', 'warehouses', 'customers', 'products'));
    }

    public function store(Request $request, RecordLockService $lockService)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'product_id' => 'required|array',
                'product_id.*' => 'required|numeric',
                'quantity' => 'required|array',
                'quantity.*' => 'required|numeric|min:1',
                'unit_price' => 'required|array',
                'unit_price.*' => 'required|numeric|min:0',
                'price' => 'required|array',
                'price.*' => 'required|numeric|min:0',
                'return_date' => 'required|date',
                'biller_id' => 'required|numeric',
            ]);
            // return $validated;

            $product_order_data = $request->session()->get('product_order_data');

            if (!$product_order_data || !isset($product_order_data[0])) {
                throw new \Exception('Session data not found. Please select an order first.');
            }

            $order_id = $product_order_data[0]['product_order_id'];
            $order = ProductOrder::findOrFail($order_id);
            if ((int) $order->delivary_method === 1 && (int) $order->payment_status === 1) {
                return redirect()->back()->with('error', 'Paid dropship orders cannot be returned.');
            }
            $shipping_charge = $order->shipping_charge ?? 0;
            $warehouseId = $order->warehouse_id;


            $total_qty = 0;
            $grand_total_amount = 0;
            $return_items = [];

            // Process each returned item
            foreach ($request->product_id as $key => $product_id) {
                if (!isset($request->delete_check[$product_id]) || $request->delete_check[$product_id] != 1) {
                    continue;
                }

                $quantity = $request->quantity[$key];
                $unit_price = $request->unit_price[$key];
                $sale_price = $request->price[$key];
                $total_amount = $quantity * $sale_price;

                $return_items[] = [
                    'warehouse_id' => $warehouseId,
                    'customer_id' => $product_order_data[0]['customer_id'],
                    'product_id' => $product_id,
                    'product_name' => $request->product_name[$key],
                    'product_sku' => $request->product_sku[$key],
                    'product_type' => $request->product_type[$key],
                    'brand_id' => $request->brand_id[$key],
                    'product_size_id' => $request->product_size_id[$key],
                    'product_color_id' => $request->product_color_id[$key],
                    'unit_price' => $unit_price,
                    'price' => $sale_price, // Assuming price is same as unit_price
                    'quantity' => $quantity,
                    'total_amount' => $total_amount,
                ];

                // return $return_items;

                $total_qty += $quantity;
                $grand_total_amount += $total_amount;
            }

            if (empty($return_items)) {
                throw new \Exception('Please select product for reurn,No Products selected for return.');
            }

            // Create the product return record
            $product_return = ProductReturn::create([
                'order_id' => $order_id,
                'biller_id' => $request->biller_id,
                'warehouse_id' => $warehouseId,
                'customer_id' => $product_order_data[0]['customer_id'],
                'product_return_publish' => 1,
                'total_qty' => $total_qty,
                'total_amount' => $grand_total_amount,
                'return_date' => $request->return_date,
                'return_note' => $request->return_note,
                'reson_for_cancellation' => $request->reson_for_cancellation,
                'created_by' => Auth::id(),
            ]);

            $product_return->product_return_item()->createMany($return_items);

            //dd($product_return);

            // Update inventory and order status
            foreach ($return_items as $item) {
                $ord_item = ProductOrderItem::where('product_id', $item['product_id'])
                    ->where('product_order_id', $order_id)
                    ->firstOrFail();

                if ($item['product_type'] == 3) {
                    $combo_products = ComboProduct::where('combo_product_id', $item['product_id'])->get();
                    foreach ($combo_products as $combo_item) {
                        ProductPrice::where('product_id', $combo_item['product_id'])
                            ->where('warehouse_id', $item['warehouse_id'])
                            ->increment('quantity', $item['quantity'] * ($combo_item['offer_quantity'] ?? 1));
                    }
                } else {
                    $product = Product::find($item['product_id']);
                    $productPrice = ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])->first();

                    ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->increment('quantity', $item['quantity']);
                }

                // Update order item quantities
                $ord_item->decrement('quantity', $item['quantity']);
                $ord_item->decrement('total_amount', $item['total_amount']);
                $ord_item->increment('return_quantity', $item['quantity']);

                // Update order item status
                if ($ord_item->quantity == $item['quantity']) {
                    $ord_item->update(['status' => 0]); // Fully returned
                } elseif ($ord_item->quantity > $item['quantity']) {
                    $ord_item->update(['status' => 2]); // Partially returned
                }
            }


            // Update the main order
            $order = ProductOrder::findOrFail($order_id);
            $order->decrement('total_qty', $total_qty);
            $order->decrement('total_amount', $grand_total_amount);
            $order->decrement('sub_total', $grand_total_amount);
            $order->decrement('grand_total', $grand_total_amount);
            $order->decrement('due', $grand_total_amount);

            // Handle shipping charge if applicable
            if ($request->deleveryChearge) {
                $order->decrement('shipping_charge', $shipping_charge);
                $order->decrement('grand_total', $shipping_charge);
                $order->decrement('due', $shipping_charge);
            }


            if ($grand_total_amount > 0) {
                $updatedPayments = []; // To track updated payments

                if (
                    $request->has('payment_ids') && is_array($request->payment_ids) &&
                    $request->has('amount') && is_array($request->amount)
                ) {

                    foreach ($request->payment_ids as $paymentId) {
                        if (isset($request->amount[$paymentId])) {
                            $customerPayment = CustomerPayment::find($paymentId);
                            if ($customerPayment) {
                                $originalAmount = $customerPayment->amount;
                                $newAmount = $request->amount[$paymentId];

                                $customerPayment->update([
                                    'amount' => $newAmount,
                                    'note' => $request->note,
                                ]);

                                $amountDifference = $originalAmount - $newAmount;

                                // Adjust the order's paid and due amounts
                                $order->decrement('paid', $amountDifference);
                                $order->increment('due', $amountDifference);

                                $updatedPayments[] = $customerPayment;
                            }
                        }
                    }
                }
                $order->update(['edit_status' => 0]);
            }

            // return $customerPayment;

            DB::commit();

            $sessionData = $request->session()->get('product_order_data');
            if (!empty($sessionData) && isset($sessionData[0]['product_order_id'])) {
                $order = ProductOrder::find($sessionData[0]['product_order_id']);
                if ($order) {
                    $lockService->release($order, auth()->id());
                }
            }

            $request->session()->forget('product_order_data');
            return redirect()->route('admin.returns.index')->with('success', 'Product Return Processed Successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error processing return: ' . $e->getMessage());
        }
    }


    public function store_return_product(Request $request)
    {

        $products = Session::get('return_product_order_data');
        // return $products;
        $total_qty = 0;
        $grand_total_amount = 0;
        $customer_grand_total_amount = 0;

        $product_return_items = [];
        foreach ($products as $product) {
            $product_item = [
                'product_id' => $product['product_id'],
                'warehouse_id' => $request->warehouse_id,
                'customer_id' => $request->customer_id,
                'brand_id' => $product['brand_id'],
                'product_size_id' => $product['product_size_id'],
                'product_color_id' => $product['product_color_id'],
                'product_name' => $product['product_name'],
                'product_sku' => $product['product_sku'],
                'product_type' => $product['product_type'],
                'cost_price' => $product['cost_price'],
                'unit_price' => $product['price'],
                // 'unit_discount' => $product['price'] - $product['offer_price'],
                'price' => $product['price'],
                'customer_price' => $product['customer_price'],
                'quantity' => $product['quantity'],
                // 'total_discount' => $request->discounts,
                // 'tax_rate_id' => $request->tax_rate_id,
                // 'taxes_value' => ceil(($product['offer_price'] / 100) * $product['tax_rate']),
                'total_amount' => $product['price'] * $product['quantity'],
                'customer_total_amount' => $product['customer_price'] * $product['quantity']
            ];
            array_push($product_return_items, $product_item);

            $grand_total_amount += $product['price'] * $product['quantity'];
            $customer_grand_total_amount += $product['customer_price'] * $product['quantity'];
            $total_qty += $product['quantity'];
        }

        // if ($request->hasfile('attachment')) {
        //     $attachment = $request->file('attachment');
        //     $folder = 'files';
        //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
        // }

        $product_return = [
            'customer_id' => $request->customer_id,
            'biller_id' => Auth::user()->id,
            'warehouse_id' => $request->warehouse_id,
            'total_qty' => $total_qty,
            'total_amount' => $grand_total_amount,
            'customer_total_amount' => $customer_grand_total_amount,

            'reference_no' => $request->reference_no,
            'return_date' => $request->return_date,
            'return_note' => $request->return_note,
            'reson_for_cancellation' => $request->reson_for_cancellation,

            // 'product_items' => $product_items


        ];

        $request->session()->forget('return_product_order_data');
        $request->session()->forget('return_order_warehouse_customer');

        $created_order = ProductReturn::create($product_return);
        $created_order->product_return_item()->createMany($product_return_items);

        foreach ($product_return_items as $item) {
            // return  $item['product_id'];
            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->increment('quantity', $item['quantity']);
        }

        return redirect()->route('admin.returns.index')->with('success', 'Product Return Successfully!!!');
    }

    public function show($id)
    {
        $return_details = ProductReturn::with(['product_return_item' => function ($query) {
            $query->with('product');
        }, 'warehouse'])->findOrFail($id);
        return view('admin.pages.returns.details', compact('return_details'));
    }


    public function edit($id)
    {
        //
    }


    public function update(Request $request, $id)
    {
        //
    }


    public function destroy($id)
    {
        $returnItems = ProductReturn::with('product_return_item')->findOrFail($id);

        foreach ($returnItems->product_return_item as $item) {
            ProductPrice::where('product_id', $item->product_id)
                ->where('warehouse_id', $item->warehouse_id)
                ->decrement('quantity', $item->quantity);
        }
        ProductReturn::destroy($id);
        return redirect()->back()->with('error', ' Return Product Deleted successfully!');
    }



    //old code
    public function search_order_for_return2(Request $request)
    {
        $product_orders = [];
        $search_result = $request->term;
        if ($search_result != "") {
            $result =  explode('-', $search_result);
            $order_id = intval(end($result));
        }
        // $search_result = ltrim($search_result,'0'); //it's also working
        $search_result = intval($result[2]);

        //$product_return = ProductReturn::where('order_id', $search_result)->first();

        // if ($product_return) {
        // $order = "Already added this order";
        // $results[] = array('value' =>  $order, 'data' => 0);
        // return response()->json($results);
        // } else {
        $product_orders = ProductOrder::select("id")
            ->where('id', 'LIKE', "%$search_result%")
            ->where('payment_status', '!=', 1)
            ->get();

        if ($product_orders->isEmpty()) {

            $checkOrder = ProductOrder::where('id', $order_id)->first();

            if ($checkOrder && $checkOrder->edit_status == 1) {
                return response()->json([[
                    'value' => "This order needs editing. Do you want to proceed?",
                    'needs_confirmation' => true,
                    'order_id' => $order_id,
                    'has_edit_status' => true
                ]]);
            } else {
                return response()->json([['value' => "Order Not Found or Already paid. Contact with admin", 'data' => 0]]);
            }
            // $order = "Order Not Found or Already payment status paid.Contact with admin";
            // $results[] = array('value' =>  $order, 'data' => 0);
            // return response()->json($results);


        } else {
            foreach ($product_orders as $product_order) {
                $extrastr = $product_order->id;

                if (strlen($product_order->id) < 6) {
                    $extrastr = substr('000000', 0, floor(6 - strlen($product_order->id)));
                }

                $order =  'ORD' . '-' . date('Ymd', strtotime($product_order->order_date)) . '-' . $extrastr . $product_order->id;
                $results[] = array('value' =>  $order, 'data' => $product_order->id);
            }
            return  response()->json($results);
            //}
        }
    }

    //old code
    // public function return_order_details(Request $request)
    // {
    //     if ($request->id != 0) {
    //         $order_details = ProductOrder::with(['warehouse', 'order_items'])
    //             ->find($request->id);


    //         foreach ($order_details->order_items as $item) {


    //             $return_item_list[] = array(
    //                 "product_order_id" => $request->id,
    //                 "warehouse_id" => $item->warehouse_id,
    //                 "customer_id" => $order_details->customer_id,
    //                 "product_id" => $item->product_id,

    //                 "product_name" => $item->product_name,
    //                 "product_sku" => $item->product_sku,
    //                 "product_type" => $item->product_type,

    //                 "brand_id" => $item->brand_id,
    //                 "product_size_id" => $item->product_size_id,
    //                 "product_color_id" => $item->product_color_id,

    //                 "cost_price" => $item->cost_price,
    //                 "unit_price" => $item->unit_price,
    //                 "unit_discount" => $item->unit_discount,
    //                 "price" => $item->price,
    //                 "customer_price" => $item->customer_price,
    //                 "quantity" => $item->quantity,
    //                 "old_quantity" => $item->quantity,
    //                 "total_discount" => $item->total_discount,
    //                 "total_amount" => $item->total_amount,
    //                 "customer_total_amount" => $item->customer_total_amount,
    //                 "is_checked" => 0,
    //             );
    //         }

    //         $data['warehouseId'] = $order_details->warehouse_id;
    //         $data['warehouseName'] = $order_details->warehouse->name;
    //         $data['customerId'] = $order_details->customer_id;
    //         $data['customerName'] = $order_details->name;

    //         $request->session()->put('product_order_data', $return_item_list);
    //         // return $order_details;

    //         $order_details =  $request->session()->get('product_order_data');



    //         $view = view('admin.pages.returns.return-list', compact('order_details'))->render();
    //         return response()->json(['html' => $view, 'data' => $data]);
    //     } else {
    //         $request->session()->forget('product_order_data');
    //         return 'Order Not Found!!!';
    //     }
    // }


    public function search_order_for_return(Request $request)
    {
        $product_orders = [];
        $search_result = $request->term;

        if ($search_result != "") {
            $result = explode('-', $search_result);
            $order_id = intval(end($result));
            $search_result = intval($result[2] ?? $order_id); // Handle cases where explode might not return 3 parts
        }

        // First check if the exact order exists
        $checkOrder = ProductOrder::query()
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
                ")->where('id', $order_id)->first();

        if (($checkOrder->online_transfer == 1
                && $checkOrder->transfer_status == 'completed')
            || ($checkOrder->online_transfer == 0
                && $checkOrder->transfer_status != 'completed')
        ) {
            if ($checkOrder) {
                if ((int) $checkOrder->delivary_method === 1 && (int) $checkOrder->payment_status === 1) {
                    return response()->json([['value' => "Paid dropship orders cannot be returned.", 'data' => 0]]);
                }

                if ($checkOrder->edit_status == 1) {
                    return response()->json([[
                        'value' => "This order needs editing. Do you want to proceed?",
                        'needs_confirmation' => true,
                        'order_id' => $order_id,
                        'has_edit_status' => true,
                        'data' => $order_id // Make sure to include this for the select handler
                    ]]);
                }

                elseif ($checkOrder->payment_status == 1) {
                    return response()->json([['value' => "Order Not Found or Already paid. Contact with admin", 'data' => 0]]);
                }
            }
            $product_orders = ProductOrder::select("id", "order_date")
                ->where('id', 'LIKE', "%$search_result%")
                ->where('payment_status', '!=', 1)
                ->get();

            if ($product_orders->isEmpty()) {
                return response()->json([['value' => "Order Not Found or Already paid. Contact with admin", 'data' => 0]]);
            }

            $results = [];
            foreach ($product_orders as $product_order) {
                $extrastr = '';
                if (strlen($product_order->id) < 6) {
                    $extrastr = str_pad('', 6 - strlen($product_order->id), '0');
                }

                $order = 'ORD-' . date('Ymd', strtotime($product_order->order_date)) . '-' . $extrastr . $product_order->id;
                $results[] = [
                    'value' => $order,
                    'data' => $product_order->id,
                    'needs_confirmation' => false
                ];
            }

            return response()->json($results);
        } else {
            return response()->json([['value' => "This order transfers are not completed yet.", 'data' => 0]]);
        }
    }

    public function return_order_details(Request $request, RecordLockService $lockService)
    {
        if ($request->id != 0) {
            $order_details = ProductOrder::with(['warehouse', 'order_items', 'customer_payments'])
                ->find($request->id);

            if (!$order_details) {
                return response()->json(['error' => 'Order not found.'], 404);
            }

            if ((int) $order_details->delivary_method === 1 && (int) $order_details->payment_status === 1) {
                return response()->json(['error' => 'Paid dropship orders cannot be returned.'], 422);
            }

            $lockResult = $lockService->acquire($order_details, auth()->id(), auth()->user()->name);
            if (!$lockResult['acquired']) {
                return response()->json([
                    'error' => "This order is currently being processed for return by {$lockResult['locked_by']}. Please try again later."
                ], 423);
            }

            // Initialize payment history HTML
            $payment_html = '';

            // Check if we need to show payment history
            if ($order_details->edit_status == 1) {

                $payments = $order_details->customer_payments()->get();
                $customer_payments = CustomerPayment::with('order')->where('sales_id', $request->id)
                    ->get();

                if ($payments->count() > 0) {
                    $payment_html = '<div class="panel panel-warning"><table class="table table-bordered">';
                    $payment_html .= '<thead><tr><th></th><th>Date</th><th>Customer ID</th><th>Order ID</th><th>Discount</th><th>Shipping</th><th>Amount</th><th>P.Method</th></tr></thead><tbody>';

                    foreach ($payments as $payment) {
                        $payment_html .= '<tr>';
                        $payment_html .= '<td><input type="hidden" name="payment_ids[]" value="' . $payment->id . '">' . $payment->id . '</td>';
                        // $payment_html .= '<td>'.$payment->id.'</td>';
                        $payment_html .= '<td>' . date('d/m/Y', strtotime($payment->date)) . '</td>';
                        $payment_html .= '<td>' . $payment->customer_id . '</td>';
                        $payment_html .= '<td>' . $payment->sales_id . '</td>';
                        $payment_html .= '<td>' . ($payment->order ? $payment->order->order_discount : 'N/A') . '</td>';
                        $payment_html .= '<td>' . ($payment->order ? $payment->order->shipping_charge : 'N/A') . '</td>';
                        $payment_html .= '<td><input type="text" name="amount[' . $payment->id . ']" class="form-control payment-amount" value="' . $payment->amount . '" readonly></td>';
                        $payment_html .= '<td>' . $payment->paid_by . '</td>';
                        $payment_html .= '</td>';
                    }

                    $payment_html .= '</tbody></table></div>';
                } else {
                    $payment_html = '<div class="alert alert-info">No payment history found</div>';
                }
            }

            foreach ($order_details->order_items as $item) {

                $sub_total = $item->quantity * $item->price;
                // If total_amount is not set or 0, use the calculated sub_total
                $total_amount = $item->total_amount > 0 ? $item->total_amount : $sub_total;

                $return_item_list[] = array(
                    "product_order_id" => $request->id,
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
                    "customer_price" => $item->customer_price,
                    "quantity" => $item->quantity,
                    "old_quantity" => $item->quantity,
                    "total_discount" => $item->total_discount,
                    "sub_total" => $sub_total,
                    "total_amount" => $total_amount,
                    "customer_total_amount" => $item->customer_total_amount,
                    "is_checked" => 0,
                );

                // return $return_item_list;
            }

            $data['order_id'] = $order_details->id;
            $data['warehouseId'] = $order_details->warehouse_id;
            $data['warehouseName'] = $order_details->warehouse->name;
            $data['customerId'] = $order_details->customer_id;
            $data['customerName'] = $order_details->name;
            $data['edit_status'] = $order_details->edit_status;

            $existingDiscount = 0.0;
            if (!empty($order_details->order_discount) && (float) $order_details->order_discount > 0) {
                $existingDiscount = (float) $order_details->order_discount;
            } elseif (!empty($order_details->discount) && (float) $order_details->discount > 0) {
                $existingDiscount = (float) $order_details->discount;
            }

            $data['order_discount']    = (float) ($order_details->order_discount ?? 0);
            $data['discount']          = (float) ($order_details->discount ?? 0);
            $data['coupon_discount']   = (float) ($order_details->coupon_discount ?? 0);
            $data['existing_discount'] = $existingDiscount;

            $request->session()->put('product_order_data', $return_item_list);

            $order_details = $request->session()->get('product_order_data');

            $view = view('admin.pages.returns.return-list', compact('order_details'))->render();

            return response()->json([
                'html' => $view,
                'data' => $data,
                'payment_html' => $payment_html
            ]);
        } else {
            $request->session()->forget('product_order_data');
            return 'Order Not Found!!!';
        }
    }


    public function returnTotalAmount(Request $request)
    {
        $return_list =   $request->session()->get('product_order_data');

        $data['old_quantity'] = 0;
        $data['old_amount'] = 0;

        $data['quantity'] = 0;
        $data['amount'] = 0;
        foreach ($return_list as $key => $value) {
            // Always show original sell totals (all items)
            $data['old_quantity'] += $value['old_quantity'];
            $data['old_amount']   += $value['old_quantity'] * $value['price'];

            // Only sum return totals for checked (selected) items
            if (!empty($value['is_checked'])) {
                $data['quantity'] += $value['quantity'];
                $data['amount']   += $value['total_amount'] ?? ($value['quantity'] * $value['price']);
            }
        }
        return response()->json($data);
    }


    function return_order_details_updated(Request $request)
    {
        $product_id = $request->product_id;
        $quantity = $request->return_quantity;

        $order_details =  $request->session()->get('product_order_data');
        $cart_return_lists = [];
        foreach ($order_details as $key => $returnItem) {
            $oldQty = $returnItem['old_quantity'] ?? $returnItem['quantity'];

            if ($returnItem['product_id'] == $product_id) {
                $return_total_amount = $quantity * $returnItem['price'];
                $return_customer_total_amount = $quantity * ($returnItem['customer_price'] ?? 0);
                // Use the is_checked value sent from JS (actual DOM checkbox state)
                $is_checked = $request->has('is_checked') ? (int) $request->is_checked : $returnItem['is_checked'];
                $cart_return_list = array(
                    "product_order_id" => $returnItem['product_order_id'],
                    "warehouse_id" => $returnItem['warehouse_id'],
                    "customer_id" => $returnItem['customer_id'],
                    "product_id" => $returnItem['product_id'],

                    "product_name" => $returnItem['product_name'],
                    "product_sku" => $returnItem['product_sku'],
                    "product_type" => $returnItem['product_type'],

                    "brand_id" => $returnItem['brand_id'],
                    "product_size_id" => $returnItem['product_size_id'],
                    "product_color_id" => $returnItem['product_color_id'],

                    "cost_price" => $returnItem['cost_price'],
                    "unit_price" => $returnItem['unit_price'],
                    "unit_discount" => $returnItem['unit_discount'],
                    "price" => $returnItem['price'],
                    "customer_price" => $returnItem['customer_price'] ?? 0,
                    "quantity" => $quantity,
                    "old_quantity" => $oldQty,
                    "total_discount" => $returnItem['unit_discount'] * $quantity,
                    "total_amount" => $return_total_amount,
                    "customer_total_amount" => $return_customer_total_amount,
                    "is_checked" => $is_checked,
                );
            } else {
                $cart_return_list = array(
                    "product_order_id" => $returnItem['product_order_id'],
                    "warehouse_id" => $returnItem['warehouse_id'],
                    "customer_id" => $returnItem['customer_id'],
                    "product_id" => $returnItem['product_id'],

                    "product_name" => $returnItem['product_name'],
                    "product_sku" => $returnItem['product_sku'],
                    "product_type" => $returnItem['product_type'],

                    "brand_id" => $returnItem['brand_id'],
                    "product_size_id" => $returnItem['product_size_id'],
                    "product_color_id" => $returnItem['product_color_id'],

                    "cost_price" => $returnItem['cost_price'],
                    "unit_price" => $returnItem['unit_price'],
                    "unit_discount" => $returnItem['unit_discount'],
                    "price" => $returnItem['price'],
                    "customer_price" => $returnItem['customer_price'] ?? 0,
                    "quantity" => $returnItem['quantity'],
                    "old_quantity" => $oldQty,
                    "total_discount" => $returnItem['total_discount'],
                    "total_amount" => $returnItem['total_amount'],
                    "customer_total_amount" => $returnItem['customer_total_amount'] ?? 0,
                    "is_checked" => $returnItem['is_checked'],
                );
            }
            array_push($cart_return_lists, $cart_return_list);
        }
        $request->session()->forget('product_order_data');
        $request->session()->put('product_order_data', $cart_return_lists);
        $order_details = $request->session()->get('product_order_data');

        if ($order_details) {

            $view = view('admin.pages.returns.return-list', compact('order_details'))->render();
            return response()->json(['html' => $view]);
        } else {
            return 'Order Not Found!!!';
        }
    }

    function return_order_details_deleted(Request $request)
    {
        $product_id = $request->product_id;
        $quantity = $request->return_quantity;


        $order_details =  $request->session()->get('product_order_data');

        foreach ($order_details as $key => $returnItem) {
            if ($returnItem['product_id'] == $product_id) {
                $return_customer_total_amount = $quantity * $returnItem['customer_price'] ?? 0;
            } else {
                $cart_return_list = array(
                    "product_order_id" => $returnItem['product_order_id'],
                    "warehouse_id" => $returnItem['warehouse_id'],
                    "customer_id" => $returnItem['customer_id'],
                    "product_id" => $returnItem['product_id'],

                    "product_name" => $returnItem['product_name'],
                    "product_sku" => $returnItem['product_sku'],
                    "product_type" => $returnItem['product_type'],

                    "brand_id" => $returnItem['brand_id'],
                    "product_size_id" => $returnItem['product_size_id'],
                    "product_color_id" => $returnItem['product_color_id'],

                    "cost_price" => $returnItem['cost_price'],
                    "unit_price" => $returnItem['unit_price'],
                    "unit_discount" => $returnItem['unit_discount'],
                    "price" => $returnItem['price'],
                    "customer_price" => $returnItem['customer_price'] ?? 0,
                    "customer_total_amount" => $returnItem['customer_total_amount'] ?? 0,
                    "quantity" => $returnItem['quantity'],
                    "old_quantity" => $returnItem['old_quantity'],
                    "total_discount" => $returnItem['total_discount'],
                    "total_amount" => $returnItem['total_amount'],
                    "is_checked" => $returnItem['is_checked'],
                );
                $cart_return_lists[] = $cart_return_list;
            }
        }
        $request->session()->forget('product_order_data');
        $request->session()->put('product_order_data', $cart_return_lists);
        $order_details = $request->session()->get('product_order_data');

        if ($order_details) {

            $view = view('admin.pages.returns.return-list', compact('order_details'))->render();
            return response()->json(['html' => $view]);
        } else {
            return 'Order Not Found!!!';
        }
    }

    function total_return_update_add_is_checked(Request $request)
    {
        $product_id = $request->product_id;
        $order_details = $request->session()->get('product_order_data');

        foreach ($order_details as $key => $returnItem) {
            if ($returnItem['product_id'] == $product_id) {
                $qty = $request->filled('return_quantity') ? $request->return_quantity : $returnItem['quantity'];
                $return_total_amount = $qty * $returnItem['price'];
                $return_customer_total_amount = $qty * ($returnItem['customer_price'] ?? 0);

                if ($request->has('is_checked')) {
                    $checked_product = (int) $request->is_checked;
                } else {
                    $checked_product = $returnItem['is_checked'] == 1 ? 0 : 1;
                }

                $cart_return_list = array(
                    "product_order_id" => $returnItem['product_order_id'],
                    "warehouse_id" => $returnItem['warehouse_id'],
                    "customer_id" => $returnItem['customer_id'],
                    "product_id" => $returnItem['product_id'],

                    "product_name" => $returnItem['product_name'],
                    "product_sku" => $returnItem['product_sku'],
                    "product_type" => $returnItem['product_type'],

                    "brand_id" => $returnItem['brand_id'],
                    "product_size_id" => $returnItem['product_size_id'],
                    "product_color_id" => $returnItem['product_color_id'],

                    "cost_price" => $returnItem['cost_price'],
                    "unit_price" => $returnItem['unit_price'],
                    "unit_discount" => $returnItem['unit_discount'],
                    "price" => $returnItem['price'],
                    "customer_price" => $returnItem['customer_price'] ?? 0,
                    "customer_total_amount" => $return_customer_total_amount,
                    "quantity" => $qty,
                    "old_quantity" => $returnItem['old_quantity'],
                    "total_discount" => $returnItem['unit_discount'] * $qty,
                    "total_amount" => $return_total_amount,
                    "is_checked" => $checked_product,
                );
                $cart_return_lists[] = $cart_return_list;
            } else {
                $cart_return_list = array(
                    "product_order_id" => $returnItem['product_order_id'],
                    "warehouse_id" => $returnItem['warehouse_id'],
                    "customer_id" => $returnItem['customer_id'],
                    "product_id" => $returnItem['product_id'],

                    "product_name" => $returnItem['product_name'],
                    "product_sku" => $returnItem['product_sku'],
                    "product_type" => $returnItem['product_type'],

                    "brand_id" => $returnItem['brand_id'],
                    "product_size_id" => $returnItem['product_size_id'],
                    "product_color_id" => $returnItem['product_color_id'],

                    "cost_price" => $returnItem['cost_price'],
                    "unit_price" => $returnItem['unit_price'],
                    "unit_discount" => $returnItem['unit_discount'],
                    "price" => $returnItem['price'],
                    "customer_price" => $returnItem['customer_price'] ?? 0,
                    "customer_total_amount" => $returnItem['customer_total_amount'] ?? 0,
                    "quantity" => $returnItem['quantity'],
                    "old_quantity" => $returnItem['old_quantity'],
                    "total_discount" => $returnItem['total_discount'],
                    "total_amount" => $returnItem['total_amount'],
                    "is_checked" => $returnItem['is_checked'],
                );
                $cart_return_lists[] = $cart_return_list;
            }
        }
        $request->session()->forget('product_order_data');
        $request->session()->put('product_order_data', $cart_return_lists);
        $order_details = $request->session()->get('product_order_data');

        if ($order_details) {

            $view = view('admin.pages.returns.return-list', compact('order_details'))->render();
            return response()->json(['html' => $view]);
        } else {
            return 'Order Not Found!!!';
        }
    }

    public function product_return_session_destroy(Request $request, RecordLockService $lockService)
    {
        $sessionData = $request->session()->get('product_order_data');
        if (!empty($sessionData) && isset($sessionData[0]['product_order_id'])) {
            $order = ProductOrder::find($sessionData[0]['product_order_id']);
            if ($order) {
                $lockService->release($order, auth()->id());
            }
        }
        $request->session()->forget('product_order_data');
        return back()->with('info', 'Reset successfully!');
    }

    public function return_products_modal(Request $request, $id = null)
    {
        $returnId = $id ?: $request->id;

        $return_details = ProductReturn::with(['product_return_item' => function ($query) {
            $query->with('product');
        }, 'warehouse', 'customer', 'user'])->findOrFail($returnId);

        $view = view('admin.pages.returns.show-modal', compact('return_details'))->render();
        return response()->json(['html' => $view]);
    }

    // single product return methods //
    public function search_order_item_details(Request $request)
    {

        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $return_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $return_price = $request->sale_price;
        $type = $request->type;
        // return $product_id;

        // $isOrdItem = ProductOrderItem::where('warehouse_id', $warehouse_id)
        // ->where('product_id', $product_id)
        // ->where('customer_id', $customer_id)->first();

        $isOrdItem = DB::table('product_orders')
            ->join('product_order_items', 'product_orders.id', '=', 'product_order_items.product_order_id')
            ->select('product_order_items.*', 'product_order_items.customer_id')
            ->where('product_orders.warehouse_id', $warehouse_id)
            ->where('product_order_items.product_id', $product_id)
            ->where('product_orders.customer_id', $customer_id)
            ->first();

        if ($isOrdItem) {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $isOrdItem->product_id)->where('product_prices.warehouse_id', $isOrdItem->warehouse_id)
                ->first();
            if ($product_details) {
                $return_order_warehouse_customer = $request->session()->get('return_order_warehouse_customer');
                if (!$return_order_warehouse_customer) {
                    $return_order_warehouse_customers = array(

                        "warehouse_id" => $warehouse_id,
                        "customer_id" => $customer_id,

                    );
                    $request->session()->put('return_order_warehouse_customer', $return_order_warehouse_customers);
                }

                $cart_list = $request->session()->get('return_product_order_data');
                if (!$cart_list) {

                    $cart_product_list[] = array(
                        "product_order_id" => NULL,
                        "warehouse_id" => $warehouse_id,
                        "customer_id" => $customer_id,
                        "product_id" => $product_details->product_id,

                        "product_name" => $product_details->name,
                        "product_sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,

                        "brand_id" => $product_details->brand_id,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,

                        "cost_price" => $product_details->cost_price,
                        "unit_price" => $product_details->unit_price,
                        "unit_discount" => $product_details->unit_discount,
                        "price" => $product_details->price,
                        "quantity" => $return_quantity,
                        "old_quantity" => $product_details->quantity,
                        "total_discount" => $product_details->total_discount,
                        "total_amount" => $product_details->total_amount,
                    );
                    $request->session()->put('return_product_order_data', $cart_product_list);
                } else {

                    $product_has = 0;
                    $cart_product_list_pp = Session::get('return_product_order_data');
                    foreach ($cart_list as $key => $value) {

                        if ($cart_product_list_pp[$key]['product_id'] == $product_id && $cart_product_list_pp[$key]['warehouse_id'] == $warehouse_id) {

                            if ($type == 1) {
                                $return_quantity = $cart_product_list_pp[$key]['quantity'] + 1;
                            } elseif ($type == 2) {
                                $return_quantity = $return_quantity;
                            }


                            $cart_product_list_ar = array(
                                "product_order_id" => NULL,
                                "warehouse_id" => $warehouse_id,
                                "customer_id" => $value['customer_id'],
                                "product_id" => $value['product_id'],

                                "product_name" => $value['product_name'],
                                "product_sku" => $value['product_sku'],
                                "product_type" => $value['product_type'],

                                "brand_id" => $value['brand_id'],
                                "product_size_id" => $value['product_size_id'],
                                "product_color_id" => $value['product_color_id'],

                                "cost_price" => $value['cost_price'],
                                "unit_price" => $value['unit_price'],
                                "unit_discount" => $value['unit_discount'],
                                "price" => $return_price,
                                "quantity" => $return_quantity,
                                "old_quantity" => $value['quantity'],
                                "total_discount" => $value['total_discount'],
                                "total_amount" => $value['total_amount'],
                            );


                            $product_has = 1;
                        } else {

                            $cart_product_list_ar = array(
                                "product_order_id" => NULL,
                                "warehouse_id" => $cart_product_list_pp[$key]['warehouse_id'],
                                "customer_id" => $cart_product_list_pp[$key]['customer_id'],
                                "product_id" => $cart_product_list_pp[$key]['product_id'],
                                "product_name" => $cart_product_list_pp[$key]['product_name'],
                                "product_sku" => $cart_product_list_pp[$key]['product_sku'],
                                "product_type" => $cart_product_list_pp[$key]['product_type'],
                                "brand_id" => $cart_product_list_pp[$key]['brand_id'],
                                "product_size_id" => $cart_product_list_pp[$key]['product_size_id'],
                                "product_color_id" => $cart_product_list_pp[$key]['product_color_id'],
                                "cost_price" => $cart_product_list_pp[$key]['cost_price'],
                                "unit_price" => $cart_product_list_pp[$key]['unit_price'],
                                "unit_discount" => $cart_product_list_pp[$key]['unit_discount'],
                                "price" => $cart_product_list_pp[$key]['price'],
                                "quantity" =>  $cart_product_list_pp[$key]['quantity'],
                                "old_quantity" => $cart_product_list_pp[$key]['old_quantity'],
                                "total_discount" => $cart_product_list_pp[$key]['total_discount'],
                                "total_amount" => $cart_product_list_pp[$key]['total_amount'],
                            );
                        }
                        $cart_product_list[] = $cart_product_list_ar;
                    }

                    $request->session()->forget('return_product_order_data');

                    $request->session()->put('return_product_order_data', $cart_product_list);

                    if ($product_has == 0) {
                        $cart_product_list = array(
                            "product_order_id" => NULL,
                            "warehouse_id" => $warehouse_id,
                            "customer_id" => $customer_id,
                            "product_id" => $product_details->product_id,

                            "product_name" => $product_details->name,
                            "product_sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,

                            "brand_id" => $product_details->brand_id,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,

                            "cost_price" => $product_details->cost_price,
                            "unit_price" => $product_details->unit_price,
                            "unit_discount" => $product_details->unit_discount,
                            "price" => $product_details->price,
                            "quantity" => $return_quantity,
                            "old_quantity" => $product_details->quantity,
                            "total_discount" => $product_details->total_discount,
                            "total_amount" => $product_details->total_amount,
                        );
                        $request->session()->push('return_product_order_data', $cart_product_list);
                    }
                }
                // $cart_product_list = $request->session()->get('return_product_order_data');
                // return $cart_product_list;

                return response()->json($product_details);
            } else {
                //$request->session()->forget('return_product_order_data');

                $msg = ['msg' => "Order Item not found!", 'data' => 0];
                return response()->json($msg);
            }
        } else {
            //$request->session()->forget('return_product_order_data');

            $msg = ['msg' => "Item not found for Order on this warehouse and customer", 'data' => 0];
            return response()->json($msg);
        }
        // return  $product_details;

    }

    public function return_cart_product_delete(Request $request)
    {
        $product_id = $request->product_id;
        // $customer_id = $request->customer_id;
        $cart_list = $request->session()->get('return_product_order_data');
        if (!$cart_list) {
            $request->session()->forget('return_product_order_data');
            return 0;
        } else {
            $cart_product_list_pp = Session::get('return_product_order_data');
            foreach ($cart_list as $key => $value) {

                if ($cart_product_list_pp[$key]['product_id'] == $product_id) {
                } else {

                    $cart_product_list_ar = array(
                        "product_order_id" => NULL,
                        "warehouse_id" => $cart_product_list_pp[$key]['warehouse_id'],
                        "customer_id" => $cart_product_list_pp[$key]['customer_id'],
                        "product_id" => $cart_product_list_pp[$key]['product_id'],
                        "product_name" => $cart_product_list_pp[$key]['product_name'],
                        "product_sku" => $cart_product_list_pp[$key]['product_sku'],
                        "product_type" => $cart_product_list_pp[$key]['product_type'],
                        "brand_id" => $cart_product_list_pp[$key]['brand_id'],
                        "product_size_id" => $cart_product_list_pp[$key]['product_size_id'],
                        "product_color_id" => $cart_product_list_pp[$key]['product_color_id'],
                        "cost_price" => $cart_product_list_pp[$key]['cost_price'],
                        "unit_price" => $cart_product_list_pp[$key]['unit_price'],
                        "unit_discount" => $cart_product_list_pp[$key]['unit_discount'],
                        "price" => $cart_product_list_pp[$key]['price'],
                        "quantity" => $cart_product_list_pp[$key]['quantity'],
                        "old_quantity" => $cart_product_list_pp[$key]['old_quantity'],
                        "total_discount" => $cart_product_list_pp[$key]['total_discount'],
                        "total_amount" => $cart_product_list_pp[$key]['total_amount'],
                    );
                    $cart_product_list[] = $cart_product_list_ar;
                }
            }
            $request->session()->forget('return_product_order_data');

            $request->session()->put('return_product_order_data', $cart_product_list);
            return response()->json($cart_product_list);
        }
    }

    public function return_get_total_amount_quantity(Request $request)
    {
        $cart_list = $request->session()->get('return_product_order_data');

        $data['return_quantity'] = 0;
        $data['return_amount'] = 0;

        foreach ($cart_list as $key => $value) {
            $data['return_quantity'] +=  $value['quantity'];
            $data['return_amount'] +=  $value['quantity'] * $value['price'];
        }
        return response()->json($data);
        // return $amount;
    }
    public function single_product_return_session_destroy(Request $request)
    {
        $request->session()->forget('return_product_order_data');
        $request->session()->forget('return_order_warehouse_customer');
        return back()->with('info', 'Reset successfully!');
    }
}
