<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\Supplier;
use App\Models\TaxRate;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Exports\QuotationExport;
use App\Exports\QuotationListExport;
use Excel;
use PDF;
class QuotationController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:quotations-list|quotations-create|quotations-edit|quotations-delete', ['only' => ['index', 'show', 'exportExcel', 'exportPDF']]);
        $this->middleware('permission:quotations-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:quotations-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:quotations-delete', ['only' => ['destroy']]);
    }

    protected function getQuotationQuery(Request $request)
    {
        $keyword      = trim($request->get('keyword', ''));
        $warehouse_id = $request->get('warehouse_id');
        $order_status = $request->get('order_status');

        return Quotation::with(['biller', 'customer', 'supplier', 'warehouse'])
            ->when($warehouse_id, function ($q, $whId) {
                $q->where('warehouse_id', $whId);
            })
            ->when($order_status !== null && $order_status !== '', function ($q) use ($order_status) {
                $q->where('order_status', $order_status);
            })
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('id', 'like', "%{$keyword}%")
                        ->orWhere('reference_no', 'like', "%{$keyword}%")
                        ->orWhere('name', 'like', "%{$keyword}%")
                        ->orWhere('phone', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%")
                        ->orWhere('quotation_date', 'like', "%{$keyword}%")
                        ->orWhereHas('customer', function ($c) use ($keyword) {
                            $c->where('name', 'like', "%{$keyword}%")
                              ->orWhere('phone', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('supplier', function ($s) use ($keyword) {
                            $s->where('name', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('biller', function ($b) use ($keyword) {
                            $b->where('name', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('warehouse', function ($w) use ($keyword) {
                            $w->where('name', 'like', "%{$keyword}%");
                        });
                });
            })
            ->orderBy('id', 'DESC');
    }

    public function index(Request $request)
    {
        $per_page = (int) $request->get('per_page', 20);
        $per_page = in_array($per_page, [10, 20, 25, 50, 100], true) ? $per_page : 20;

        $keyword      = trim($request->get('keyword', ''));
        $warehouse_id = $request->get('warehouse_id');
        $order_status = $request->get('order_status');

        $quotes = $this->getQuotationQuery($request)->paginate($per_page)->appends($request->query());
        $warehouses = Warehouse::where('status', 1)->orderBy('name', 'ASC')->get();

        return view('admin.pages.quotation.index', compact('quotes', 'warehouses', 'per_page', 'keyword', 'warehouse_id', 'order_status'));
    }

    public function create()
    {
        $biller = Auth::user();
        $customers = Customer::orderBy('name', 'ASC')->get();
        $warehouses = Warehouse::where('status',1)->orderBy('id', 'ASC')->get();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        return view(
            'admin.pages.quotation.add',
            compact('biller', 'customers', 'warehouses', 'suppliers', 'taxes')
        );
    }

    public function store(Request $request)
    {
        // return $request->all();
        $total_qty = $request->quantity1;
        $taxes_value =  $request->taxes_value ? $request->taxes_value : 0;
        $shipping = $request->shipping_charge ? $request->shipping_charge : 0;

        $total = $request->sub_total_amount + $taxes_value + $shipping;
        $order_discount = $request->order_discount ? $request->order_discount : 0;
        $grand_total = $total - $order_discount;
        $customer_id = $request->customer_id;

        // $tax = TaxRate::find($request->taxes_id);

        $customer = Customer::find($customer_id);
        $customer_details = CustomerAddress::where('customer_id', $customer_id)->first();

        $products = Session::get('quotation_product_list');
        // return $products;
        $product_items = [];
        foreach ($products as $product) {
            $product_item = [
                'brand_id' => $product['brand_id'],
                'product_id' => $product['product_id'],
                'warehouse_id' => $request->warehouse_id,
                'customer_id' => $request->customer_id ? $request->customer_id : NULL,
                'supplier_id' => $request->supplier_id  ? $request->supplier_id : NULL,
                'product_size_id' => $product['product_size_id'],
                'product_color_id' => $product['product_color_id'],
                'product_name' => $product['name'],
                'product_sku' => $product['sku'],
                'product_type' => $product['product_type'],
                'cost_price' => $product['cost_price'],
                'unit_price' => $product['price'],
                'price' => $product['sale_price'],
                'quantity' => $product['sale_quantity'],
                'total_amount' => $product['sale_price'] * $product['sale_quantity'],
            ];
            array_push($product_items, $product_item);
        }

        // if ($request->hasfile('attachment')) {
        //     $attachment = $request->file('attachment');
        //     $folder = 'files';
        //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
        // }

        $quotation = [
            'biller_id' => Auth::user()->id,
            'warehouse_id' => $request->warehouse_id,
            'customer_id' => $request->customer_id ? $request->customer_id : NULL,
            'supplier_id' => $request->supplier_id  ? $request->supplier_id : NULL,

            'customer_type' => 'register',

            'name' => $customer ? $customer->name : NUll,
            'phone' => $customer ? $customer->phone : NUll,
            'email' => $customer ? $customer->email : NUll,
            'address' => $customer_details ? $customer_details->address : NUll,
            'company' => 'ABCD',

            'billing_name' => $customer_details ? $customer_details->name : NUll,
            'billing_phone' => $customer_details ? $customer_details->phone : NUll,
            'billing_email' => $customer_details ? $customer_details->email : NUll,
            'billing_address' => $customer_details ? $customer_details->address : NUll,
            'billing_company' => 'ABCD',

            'tax_rate_id' => $request->taxes_id,
            'taxes_value' => $request->taxes_value ? $request->taxes_value : 0,

            'reference_no' => $request->reference_no,
            'total_qty' => $total_qty,

            'total_amount' => $request->sub_total_amount,
            'shipping_charge' => $shipping,
            'sub_total' => $total,
            'order_discount' => $order_discount,
            'grand_total' => $grand_total,

            'quotation_date' => $request->quotation_date,
            'order_status' => $request->order_status,
            'process_by' => Auth::user()->id,
            'created_by' => Auth::user()->id,
            'quotation_date' => $request->quotation_date,
            'note' => $request->note,
            // 'attachment' => $attachment,
            // 'product_items' => $product_items

        ];

        $created_quotation = Quotation::create($quotation);
        $created_quotation->quotation_items()->createMany($product_items);

        $request->session()->forget('quotation_product_list');
        $request->session()->forget('quotation_warehouse_customer_supplier');
        return redirect()->route('admin.quotations.index')->with('success', 'Add Quotation Successfully!!!');
    }

    public function show($id)
    {
        $quotation_details = Quotation::with('quotation_items', 'customer', 'warehouse', 'supplier')
            ->findOrFail($id);
        return view('admin.pages.quotation.details', compact('quotation_details'));
    }

    public function showModal(Request $request)
    {
        $quotation_details = Quotation::with('quotation_items', 'customer', 'warehouse', 'supplier')
            ->findOrFail($request->quotation_id);
        $view = view('admin.pages.quotation.details_modal_body', compact('quotation_details'))->render();
        return response()->json(['html' => $view]);
    }

    public function edit(Request $request, $id)
    {

        $biller = Auth::user();
        $customers = Customer::orderBy('name', 'ASC')->get();
        $warehouses = Warehouse::all();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();

        $quotation_details = Quotation::with('quotation_items', 'warehouse', 'supplier',)
            ->findOrFail($id);

        if (Session::has('update_quotation_product_list')) {
            $request->session()->forget('update_quotation_product_list');
        }


        foreach ($quotation_details->quotation_items as  $item) {

            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $item->product_id)
                ->where('product_prices.warehouse_id', $item->warehouse_id)
                ->where('product_prices.deleted_at', NULL)
                ->first();

            $update_quotation_product_list[] = array(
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
                "quantity" => $product_details->quantity,
                "sale_quantity" => $item->quantity,

                "tax_rate" => $item->tax_rate,
                "offer_start_date" => $product_details->offer_start_date,
                "offer_end_date" => $product_details->offer_end_date,

            );
			//return $update_quotation_product_list;
            $request->session()->put('update_quotation_product_list', $update_quotation_product_list);
        }
        return view(
            'admin.pages.quotation.edit',
            compact('quotation_details', 'biller', 'customers', 'warehouses', 'suppliers', 'taxes')
        );
    }

    public function update(Request $request, $id)
    {
        $total_qty = $request->quantity1;
        $taxes_value =  $request->taxes_value ? $request->taxes_value : 0;
        $shipping = $request->shipping_charge ? $request->shipping_charge : 0;

        $total = $request->sub_total_amount + $taxes_value + $shipping;
        $order_discount = $request->order_discount ? $request->order_discount : 0;
        $grand_total = $total - $order_discount;

        $customer_id = $request->customer_id;
        $customer = Customer::find($customer_id);
        $customer_details = CustomerAddress::where('customer_id', $customer_id)->first();

        $products = Session::get('update_quotation_product_list');
        // return $products;
        $product_items = [];
        foreach ($products as $product) {
            $qty = $product['sale_quantity'] ? $product['sale_quantity'] : $request->sale_quantity;
            $price = $product['sale_price'] ? $product['sale_price'] : $request->net_price;
            $product_item = [
                'brand_id' => $product['brand_id'],
                'product_id' => $product['product_id'],
                'warehouse_id' => $request->warehouse_id,
                'customer_id' => $request->customer_id ? $request->customer_id : NULL,
                'supplier_id' => $request->supplier_id ? $request->supplier_id : NULL,
                'product_size_id' => $product['product_size_id'],
                'product_color_id' => $product['product_color_id'],
                'product_name' => $product['name'],
                'product_sku' => $product['sku'],
                'product_type' => $product['product_type'],
                'cost_price' => $product['cost_price'],
                'unit_price' => $product['price'],
                'price' => $price,
                'quantity' => $qty,
                'total_amount' => $price * $qty,
            ];
            array_push($product_items, $product_item);
        }

        // if ($request->hasfile('attachment')) {
        //     $attachment = $request->file('attachment');
        //     $folder = 'files';
        //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
        // }

        $quotation = [
            'biller_id' => Auth::user()->id,
            'warehouse_id' => $request->warehouse_id,
            'customer_id' => $request->customer_id ? $request->customer_id : NULL,
            'supplier_id' => $request->supplier_id  ? $request->supplier_id : NULL,

            'customer_type' => 'register',

            'name' => $customer ? $customer->name : NUll,
            'phone' => $customer ? $customer->phone : NUll,
            'email' => $customer ? $customer->email : NUll,
            'address' => $customer ? $customer->address : NUll,
            'company' => 'ABCD',

            'billing_name' => $customer_details ? $customer_details->name : NUll,
            'billing_phone' => $customer_details ? $customer_details->phone : NUll,
            'billing_email' => $customer_details ? $customer_details->email : NUll,
            'billing_address' => $customer_details ? $customer_details->address : NUll,
            'billing_company' => 'ABCD',

            'tax_rate_id' => $request->taxes_id,
            'taxes_value' => $request->taxes_value ? $request->taxes_value : 0,

            'reference_no' => $request->reference_no,
            'total_qty' => $total_qty,

            'total_amount' => $request->sub_total_amount,
            'shipping_charge' => $shipping,
            'sub_total' => $total,
            'order_discount' => $order_discount,
            'grand_total' => $grand_total,

            'quotation_date' => $request->quotation_date,
            'order_status' => $request->order_status,
            'process_by' => Auth::user()->id,
            'created_by' => Auth::user()->id,
            'quotation_date' => $request->quotation_date,
            'note' => $request->note,
            // 'attachment' => $attachment,
            // 'product_items' => $product_items

        ];

        $updated_quotation = Quotation::findOrFail($id);
        $updated_quotation->update($quotation);
        $updated_quotation->quotation_items()->forcedelete();
        $updated_quotation->quotation_items()->createMany($product_items);

        $request->session()->forget('quotation_product_list');
        $request->session()->forget('quotation_warehouse_customer_supplier');
        return redirect()->route('admin.quotations.index')->with('success', 'Quotation Updated Successfully!!!');
    }

    public function destroy($id)
    {
        $quotation = Quotation::findOrFail($id);
        Quotation::destroy($id);
        $quotation->quotation_items()->delete();

        return redirect()->back()->with('error', 'Quotation Deleted successfully!');
    }

    public function search_product_details(Request $request)
    {

        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $supplier_id = $request->supplier_id;
        $sale_price = $request->sale_price;
        $type = $request->type;

        $tax = TaxRate::find($request->taxes_id);
        if ($tax) {
            $taxe_rate = $tax->rate;
        } else {
            $taxe_rate = 0;
        }

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)
            ->where('product_prices.warehouse_id', $warehouse_id)
            ->where('product_prices.deleted_at', NULL)
            ->first();

        if ($product_details) {
            $order_warehouse_customer = $request->session()->get('quotation_warehouse_customer_supplier');
            if (!$order_warehouse_customer) {
                $order_warehouse_customers = array(

                    "warehouse_id" => $warehouse_id,
                    "customer_id" => $customer_id,
                    "supplier_id" => $supplier_id,

                );
                $request->session()->put('quotation_warehouse_customer_supplier', $order_warehouse_customers);
            }
            $cart_list = $request->session()->get('quotation_product_list');
            if (!$cart_list) {
                // return strtotime($product_details->offer_end_date);
                if (strtotime($product_details->offer_start_date)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                    $offer_price = $product_details->offer_price;
                } else {
                    $offer_price = 0;
                }
                $cart_product_list[] = array(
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
                    "sale_price" => $product_details->price,
                    "offer_price" => $offer_price,
                    "quantity" => $product_details->quantity,
                    "sale_quantity" => $sale_quantity,
                    "tax_rate" => $taxe_rate,
                    "offer_start_date" => $product_details->offer_start_date,
                    "offer_end_date" => $product_details->offer_end_date,

                );
                $request->session()->put('quotation_product_list', $cart_product_list);
            } else {

                $product_has = 0;
                $cart_product_list_pp = Session::get('quotation_product_list');
                foreach ($cart_list as $key => $value) {

                    if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {
                        if ($type == 1) {
                            $sale_quantity = $value['sale_quantity'] + $sale_quantity;
                        } else {
                            $sale_quantity = $sale_quantity;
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

                        $cart_product_list_ar = array(
                            "product_id" => $product_details->product_id,
                            "warehouse_id" => $product_details->warehouse_id,
                            "brand_id" => $product_details->brand_id,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "cost_price" => $product_details->cost_price,
                            "name" => $product_details->name,
                            "price" => $product_details->price,
                            "sale_price" => $sale_price,
                            "offer_price" => $sale_price,
                            "quantity" => $product_details->quantity,
                            "sale_quantity" => $sale_quantity,
                            "tax_rate" => $taxe_rate,
                            "offer_start_date" => $product_details->offer_start_date,
                            "offer_end_date" => $product_details->offer_end_date,
                        );

                        $product_has = 1;
                    } else {

                        $cart_product_list_ar = array(
                            "product_id" => $value['product_id'],
                            "warehouse_id" => $value['warehouse_id'],
                            "brand_id" => $value['brand_id'],
                            "sku" => $value['sku'],
                            "product_type" => $value['product_type'],
                            "product_size_id" => $value['product_size_id'],
                            "product_color_id" => $value['product_color_id'],
                            "cost_price" => $value['cost_price'],
                            "name" => $value['name'],
                            "price" => $value['price'],
                            "sale_price" => $value['sale_price'],
                            "offer_price" => $value['offer_price'],
                            "quantity" => $value['quantity'],
                            "sale_quantity" => $value['sale_quantity'],
                            "tax_rate" => $value['tax_rate'],
                            "offer_start_date" => $value['offer_start_date'],
                            "offer_end_date" => $value['offer_end_date'],

                        );
                    }
                    $cart_product_list[] = $cart_product_list_ar;
                }

                $request->session()->forget('quotation_product_list');

                $request->session()->put('quotation_product_list', $cart_product_list);

                if ($product_has == 0) {
                    $cart_product_list = array(
                        "product_id" => $product_details->product_id,
                        "warehouse_id" => $product_details->warehouse_id,
                        "name" => $product_details->name,
                        "brand_id" => $product_details->brand_id,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "cost_price" => $product_details->cost_price,
                        "price" => $product_details->price,
                        "sale_price" => $product_details->price,
                        "offer_price" => $product_details->offer_price,
                        "quantity" => $product_details->quantity,
                        "sale_quantity" => $sale_quantity,
                        "tax_rate" => $taxe_rate,
                        "offer_start_date" => $product_details->offer_start_date,
                        "offer_end_date" => $product_details->offer_end_date,

                    );
                    $request->session()->push('quotation_product_list', $cart_product_list);
                }
            }
            //$request->session()->forget('quotation_product_list');

            //return $cart_product_list;

            return response()->json($product_details);
        } else {
            // $request->session()->forget('order_warehouse_customer');
            // $request->session()->forget('quotation_product_list');

            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }
    public function update_search_product_details(Request $request)
    {

        $product_id = $request->id;
        $warehouse_id = $request->warehouse_id;
        $sale_quantity = $request->sale_quantity;
        $customer_id = $request->customer_id;
        $supplier_id = $request->supplier_id;
        $sale_price = $request->sale_price;
        $type = $request->type;

        $tax = TaxRate::find($request->taxes_id);
        if ($tax) {
            $taxe_rate = $tax->rate;
        } else {
            $taxe_rate = 0;
        }

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)
            ->where('product_prices.warehouse_id', $warehouse_id)
            ->where('product_prices.deleted_at', NULL)
            ->first();

        if ($product_details) {

            $cart_list = $request->session()->get('update_quotation_product_list');
            if (!$cart_list) {
                // return strtotime($product_details->offer_end_date);
                if (strtotime($product_details->offer_start_date)  <= strtotime(date('Y-m-d')) && strtotime($product_details->offer_end_date) >= strtotime(date('Y-m-d'))) {
                    $offer_price = $product_details->offer_price;
                } else {
                    $offer_price = 0;
                }
                $cart_product_list[] = array(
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
                    "sale_price" => $product_details->price,
                    "offer_price" => $offer_price,
                    "quantity" => $product_details->quantity,
                    "sale_quantity" => $sale_quantity,
                    "tax_rate" => $taxe_rate,
                    "offer_start_date" => $product_details->offer_start_date,
                    "offer_end_date" => $product_details->offer_end_date,

                );
                $request->session()->put('update_quotation_product_list', $cart_product_list);
            } else {

                $product_has = 0;
                $cart_product_list_pp = Session::get('update_quotation_product_list');
                foreach ($cart_list as $key => $value) {

                    if ($value['product_id'] == $product_id && $value['warehouse_id'] == $warehouse_id) {
                        if ($type == 1) {
                            $sale_quantity = $value['sale_quantity'] + $sale_quantity;
                        } else {
                            $sale_quantity = $sale_quantity;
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

                        $cart_product_list_ar = array(
                            "product_id" => $product_details->product_id,
                            "warehouse_id" => $product_details->warehouse_id,
                            "brand_id" => $product_details->brand_id,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "cost_price" => $product_details->cost_price,
                            "name" => $product_details->name,
                            "price" => $product_details->price,
                            "sale_price" => $sale_price,
                            "offer_price" => $sale_price,
                            "quantity" => $product_details->quantity,
                            "sale_quantity" =>$sale_quantity,
                            "tax_rate" => $taxe_rate,
                            "offer_start_date" => $product_details->offer_start_date,
                            "offer_end_date" => $product_details->offer_end_date,
                        );

                        $product_has = 1;
                    } else {

                        $cart_product_list_ar = array(
                            "product_id" => $value['product_id'],
                            "warehouse_id" => $value['warehouse_id'],
                            "brand_id" => $value['brand_id'],
                            "sku" => $value['sku'],
                            "product_type" => $value['product_type'],
                            "product_size_id" => $value['product_size_id'],
                            "product_color_id" => $value['product_color_id'],
                            "cost_price" => $value['cost_price'],
                            "name" => $value['name'],
                            "price" => $value['price'],
                            "sale_price" => $value['sale_price'],
                            "offer_price" => $value['offer_price'],
                            "quantity" => $value['quantity'],
                            "sale_quantity" => $value['sale_quantity'],
                            "tax_rate" => $value['tax_rate'],
                            "offer_start_date" => $value['offer_start_date'],
                            "offer_end_date" => $value['offer_end_date'],

                        );
                    }
                    $cart_product_list[] = $cart_product_list_ar;
                }

                $request->session()->forget('update_quotation_product_list');

                $request->session()->put('update_quotation_product_list', $cart_product_list);

                if ($product_has == 0) {
                    $cart_product_list = array(
                        "product_id" => $product_details->product_id,
                        "warehouse_id" => $product_details->warehouse_id,
                        "name" => $product_details->name,
                        "brand_id" => $product_details->brand_id,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "cost_price" => $product_details->cost_price,
                        "price" => $product_details->price,
                        "sale_price" => $product_details->price,
                        "offer_price" => $product_details->offer_price,
                        "quantity" => $product_details->quantity,
                        "sale_quantity" => $sale_quantity,
                        "tax_rate" => $taxe_rate,
                        "offer_start_date" => $product_details->offer_start_date,
                        "offer_end_date" => $product_details->offer_end_date,

                    );
                    $request->session()->push('update_quotation_product_list', $cart_product_list);
                }
            }
            //$request->session()->forget('quotation_product_list');

            //return $cart_product_list;

            return response()->json($product_details);
        } else {
            // $request->session()->forget('order_warehouse_customer');
            // $request->session()->forget('quotation_product_list');

            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }

    public function quotation_get_total_amount_quantity(Request $request)
    {
        $cart_list = $request->session()->get('quotation_product_list');
        $data['sale_quantity'] = 0;
        $data['sale_amount'] = 0;
        $data['unit_price'] = 0;
        $data['offer_price'] = 0;
        $data['discount'] = 0;
        foreach ($cart_list as $key => $value) {

            $data['unit_price'] +=  $value['price'];
            $data['offer_price'] +=  $value['offer_price'];
            $data['discount'] += $value['offer_price'] > 0 ? ($value['price'] - $value['offer_price']) * $value['sale_quantity'] : 0;
            $data['sale_quantity'] +=  $value['sale_quantity'];
            // if($value['offer_price']>0){
            //     $data['sale_amount'] +=  $value['sale_quantity'] * $value['offer_price'];
            // }else{
            $data['sale_amount'] +=  $value['sale_quantity'] * $value['sale_price'];
            // }

        }
        return response()->json($data);
        // return $amount;
    }

    public function update_quotation_get_total_amount_quantity(Request $request)
    {
        $cart_list = $request->session()->get('update_quotation_product_list');
        $data['sale_quantity'] = 0;
        $data['sale_amount'] = 0;
        $data['unit_price'] = 0;
        $data['offer_price'] = 0;
        $data['discount'] = 0;
		$data['sale_price']=0;
        foreach ($cart_list as $key => $value) {

            $data['unit_price'] +=  $value['price'];
            $data['sale_price'] +=  $value['sale_price'];
            $data['offer_price'] +=  $value['offer_price'];
            $data['discount'] += $value['offer_price'] > 0 ? ($value['sale_price'] - $value['offer_price']) * $value['sale_quantity'] : 0;
            $data['sale_quantity'] +=  $value['sale_quantity'];
            // if($value['offer_price']>0){
            //     $data['sale_amount'] +=  $value['sale_quantity'] * $value['offer_price'];
            // }else{
            $data['sale_amount'] +=  $value['sale_quantity'] * $value['sale_price'];
            // }

        }
        return response()->json($data);
        // return $amount;
    }

    public function quotation_product_delete(Request $request)
    {
        $product_id = $request->product_id;
        $customer_id = $request->customer_id;
        $cart_list = $request->session()->get('quotation_product_list');
        if (!$cart_list) {
            $request->session()->forget('quotation_product_list');
            return 0;
        } else {
            $cart_product_list_pp = Session::get('quotation_product_list');
            foreach ($cart_list as $key => $value) {

                if ($cart_product_list_pp[$key]['product_id'] == $product_id) {
                } else {

                    $cart_product_list_ar = array(
                        "product_id" => $value['product_id'],
                        "warehouse_id" => $value['warehouse_id'],
                        "brand_id" => $value['brand_id'],
                        "sku" => $value['sku'],
                        "product_type" => $value['product_type'],
                        "product_size_id" => $value['product_size_id'],
                        "product_color_id" => $value['product_color_id'],
                        "cost_price" => $value['cost_price'],
                        "name" => $value['name'],
                        "price" => $value['price'],
                        "sale_price" => $value['sale_price'],
                        "offer_price" => $value['offer_price'],
                        "quantity" => $value['quantity'],
                        "sale_quantity" => $value['sale_quantity'],
                        "tax_rate" => $value['tax_rate'],
                        "offer_start_date" => $value['offer_start_date'],
                        "offer_end_date" => $value['offer_end_date'],

                    );
                    $cart_product_list[] = $cart_product_list_ar;
                }
            }
            $request->session()->forget('quotation_product_list');

            $request->session()->put('quotation_product_list', $cart_product_list);
            return response()->json($cart_product_list);
        }
    }
    public function update_quotation_product_delete(Request $request)
    {
        $product_id = $request->product_id;
        $customer_id = $request->customer_id;
        $cart_list = $request->session()->get('update_quotation_product_list');
        if (!$cart_list) {
            $request->session()->forget('update_quotation_product_list');
            return 0;
        } else {
            $cart_product_list_pp = Session::get('update_quotation_product_list');
            foreach ($cart_list as $key => $value) {

                if ($value['product_id'] == $product_id) {
                } else {

                    $cart_product_list_ar = array(
                        "product_id" => $value['product_id'],
                        "warehouse_id" => $value['warehouse_id'],
                        "brand_id" => $value['brand_id'],
                        "sku" => $value['sku'],
                        "product_type" => $value['product_type'],
                        "product_size_id" => $value['product_size_id'],
                        "product_color_id" => $value['product_color_id'],
                        "cost_price" => $value['cost_price'],
                        "name" => $value['name'],
                        "price" => $value['price'],
                        "sale_price" => $value['sale_price'],
                        "offer_price" => $value['offer_price'],
                        "quantity" => $value['quantity'],
                        "sale_quantity" => $value['sale_quantity'],
                        "tax_rate" => $value['tax_rate'],
                        "offer_start_date" => $value['offer_start_date'],
                        "offer_end_date" => $value['offer_end_date'],

                    );
                    $cart_product_list[] = $cart_product_list_ar;
                }
            }
            $request->session()->forget('update_quotation_product_list');

            $request->session()->put('update_quotation_product_list', $cart_product_list);
            return response()->json($cart_product_list);
        }
    }

    public function quotation_session_destroy(Request $request)
    {
        $request->session()->forget('quotation_warehouse_customer_supplier');
        $request->session()->forget('quotation_product_list');
        return back()->with('info', 'Session Clear Successfully!');
    }

    public function generatePDF($id){
        $quotation_details = Quotation::with(['quotation_items.product', 'customer', 'warehouse', 'supplier', 'biller'])
            ->findOrFail($id);
        view()->share('quotation_details', $quotation_details);
        $pdf = PDF::loadView('admin.pages.quotation.myPDF', compact('quotation_details'));
        return $pdf->download('Quotation-' . $quotation_details->quotation_date . '-' . $quotation_details->id . '.pdf');
    }

    public function generateExcel($id){
        $quotation_details = Quotation::with(['quotation_items.product', 'customer', 'warehouse', 'supplier', 'biller'])
            ->findOrFail($id);
        return Excel::download(new QuotationExport($quotation_details), 'Quotation-' . $quotation_details->quotation_date . '-' . $quotation_details->id . '.xlsx');
    }

    public function exportExcel(Request $request)
    {
        $quotes = $this->getQuotationQuery($request)->get();
        return Excel::download(new QuotationListExport($quotes, $request->all()), 'Quotations-List-' . date('Y-m-d') . '.xlsx');
    }

    public function exportPDF(Request $request)
    {
        $quotes = $this->getQuotationQuery($request)->get();
        $pdf = PDF::loadView('admin.pages.quotation.list_pdf', compact('quotes'));
        $pdf->setPaper('a4', 'landscape');
        return $pdf->download('Quotations-List-' . date('Y-m-d') . '.pdf');
    }
}
