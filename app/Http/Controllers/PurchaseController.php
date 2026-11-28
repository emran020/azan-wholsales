<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturn;
use App\Models\Quotation;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\TaxRate;
use App\Models\Warehouse;
use App\Services\Purchase\PurchaseCartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use PDF;

class PurchaseController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:purchase-list|purchase-create|purchase-edit|purchase-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:purchase-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:purchase-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:purchase-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 10;
        $keyword = $request->keyword;
        $warehouse_id = $request->warehouse_id;
        $supplier_id = $request->supplier_id;
        $start_date= $request->start_date;
        $end_date =$request->end_date;
        $warehouses = Warehouse::all();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();

        // Medicine purchases have their own list (admin.medicine-purchase.index).
        $purchases = Purchase::general()
            ->orderBy('id', 'DESC')
            ->with('supplier', 'warehouse')
            ->WithFilters($keyword, $warehouse_id, $supplier_id,$start_date,$end_date)
            ->paginate($per_page)
            ->withQueryString();
            // ->get();
            $total_data= Purchase::general()->with('supplier', 'warehouse')
            ->WithFilters($keyword, $warehouse_id, $supplier_id,$start_date,$end_date)
            ->where('deleted_at', NULL)
            ->get();

        return view('admin.pages.purchases.index', compact(
            'purchases',
            'suppliers',
            'warehouses',
            'per_page',
            'warehouse_id',
            'supplier_id',
            'total_data',
        ));
    }
    public function getDataByWarehouse($warehouse_id)
    {
        $warehouses = Warehouse::all();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();

        $purchases = Purchase::general()
            ->orderBy('id', 'DESC')
            ->with('supplier', 'warehouse')
            ->where('warehouse_id', $warehouse_id)
            ->get();

        return view('admin.pages.purchases.index', compact(
            'purchases',
            'suppliers',
            'warehouses'
        ));
    }

    public function create(Request $request)
    {
        // $request->session()->forget('cart_purchase_list');

        if ($request->session()->has('product')) {
            $product = $request->session()->get('product');
        } else {
            $product = NULL;
        }
        $billers = Auth::user();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $warehouses = Warehouse::where('status',1)->orderBy('id', 'ASC')->get();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();
        return view('admin.pages.purchases.add', compact('warehouses', 'suppliers', 'taxes', 'billers'));
    }

    public function add_purchase_by_quotation(Request $request, $id, PurchaseCartService $cartService)
    {
        $billers = Auth::user();
        $taxes = TaxRate::orderBy('name', 'ASC')->get();
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();

        $quotation_details = Quotation::with('quotation_items', 'warehouse')->find($id);

        if ($quotation_details) {
            $cartService->saveHeader([
                'warehouse_id' => $quotation_details->warehouse_id,
                'supplier_id' => $quotation_details->supplier_id,
            ]);

            foreach ($quotation_details->quotation_items as $item) {
                $product_details = Product::find($item->product_id);
                $cartService->addToCart(
                    $quotation_details->supplier_id,
                    $product_details,
                    $item->price,
                    $item->quantity
                );
            }
        }

        $headerInfo = $cartService->getHeader();
        $cartItems = [];
        if ($headerInfo && isset($headerInfo['supplier_id'])) {
            $rawItems = Redis::hgetall($cartService->newPurchaseKey($headerInfo['supplier_id']));
            foreach ($rawItems as $productJson) {
                $cartItems[] = json_decode($productJson, true);
            }
        }

        return view('admin.pages.purchases.add_purchases_by_quotation', compact(
            'quotation_details', 'warehouses', 'suppliers', 'taxes', 'billers', 'headerInfo', 'cartItems'
        ));
    }

    /*public function store(Request $request)
    {
        $total = $request->sub_total_amount;

        if (!Session::has('cart_purchase_list')) {
            $request->session()->forget('cart_purchase_list');
            $request->session()->forget('purchase_warehouse_supplier');
            return redirect()->back()->with('error', 'Please add at least one item!');
        }

        DB::beginTransaction();
        try {
            $products = Session::get('cart_purchase_list');
            $purchase_items = [];
            $update_stocks = [];

            foreach ($products as $product) {
                $product_item = [
                    'product_id' => $product['product_id'],
                    'brand_id' => $product['brand_id'],
                    'warehouse_id' => $request->warehouse_id,
                    'supplier_id' => $request->supplier_id,
                    'purchase_date' => $request->purchase_date,
                    'purchase_cost' => $product['price'],
                    'expire_date' => $product['product_exp_date'],
                    'previous_average_cost' => $product['ave_cost_price'],
                    'quantity' => intval($product['quantity']),
                    'quantity_received' => intval($product['quantity']),
                    'total_cost' => ($product['price']) * $product['quantity'],
                    'created_by' => Auth::id(),
                    'status' => 3,
                ];
                $purchase_items[] = $product_item;

                $data['product'] = Product::with([
                    'brand',
                    'unit',
                    'categories.parent',
                    'productPrices.warehouse',
                    'purchase_item' => function ($query2) {
                        $query2->where('created_at', '>', '2023-09-20 10:28:13');
                    }
                ])->find($product['product_id']);

                if ($data['product']->purchase_item->sum('quantity') > 0) {
                    $product_total_cost = $data['product']->purchase_item->sum('total_cost') + $product_item['total_cost'];
                    $product_total_quantity = $data['product']->purchase_item->sum('quantity') + $product_item['quantity'];
                    $product_avg_cost = ceil($product_total_cost / $product_total_quantity);
                } else {
                    $product_avg_cost = ceil($product_item['total_cost'] / $product_item['quantity']);
                }

                Product::find($product['product_id'])->update([
                    'cost_price' => $product_avg_cost
                ]);
            }

            $product_purchase = [
                'supplier_id' => $request->supplier_id,
                'warehouse_id' => $request->warehouse_id,
                'biller_id' => Auth::id(),
                'purchase_date' => $request->purchase_date,
                'purchase_order_publish' => 1,
                'reference_no' => $request->reference_no,
                'note' => $request->note,
                'attachment' => 1,
                'payment_term' => $request->payment_term,
                'payment_gateway' => $request->payment_gateway,
                'transaction_id' => $request->transaction_id,
                'status' => $request->status,
                'payment_status' => $request->payment_status,
                'total_qty' => $request->purchase_total_qty,
                'total_amount' => $request->purchase_total_amount,
                'discount_amount' => $request->discount_amount,
                'net_total_amount' => $request->net_total_amount,
                'paid' => $request->paid,
                'due' => $request->due,
                'due_date' => $request->due_date,
                'process_by' => Auth::id(),
                'created_by' => Auth::id(),
            ];

            $created_purchase = Purchase::create($product_purchase);
            $created_purchase->purchase_items()->createMany($purchase_items);

            $extrastr = strlen($created_purchase->id) < 6
                ? substr('000000', 0, 6 - strlen($created_purchase->id))
                : '';
            $prsId = 'PRS-' . date('Ymd', strtotime($request->purchase_date)) . '-' . $extrastr . $created_purchase->id;

            if ($request->paid > 0) {
                SupplierPayment::create([
                    'supplier_id' => $request->supplier_id,
                    'purchase_id' => $created_purchase->id,
                    'amount' => $request->paid,
                    'paid_by' => $request->payment_gateway,
                    'mobile_banking' => $request->transaction_id,
                    'note' => "This payment on Purchase <strong> $prsId </strong>",
                    'date' => now(),
                    'status' => 1,
                ]);
            }

            foreach ($purchase_items as $item) {
                $productPrice = ProductPrice::firstOrNew([
                    'product_id' => $item['product_id'],
                    'warehouse_id' => $item['warehouse_id']
                ]);

                $productPrice->quantity = ($productPrice->quantity ?? 0) + $item['quantity'];
                $productPrice->save();

                $product = Product::find($item['product_id']);

                $data = [
                    'product_id' => $item['product_id'],
                    "sku" => $product->sku ?? '',
                    "supplier" => 'AzanWholeSale',
                    "name" => $product->name ?? '',
                    "price" => $product->price_2 ?? '',
                    "wholesale_price" => $product->wholesale_price ?? '',
                    "stock" => $productPrice->quantity ?? '',
                ];

                // dispatch after commit
                DB::afterCommit(function () use ($data, $item, $productPrice) {
                    SendResellerApiRequest::dispatch('update-stock', $data, 'Savers API')->onQueue('su_api');
                    UpdateRokomariStock::dispatch('purchase', $data, 'Savers API')->onQueue('su_api');
                });

                Product::where('id', $item['product_id'])->update([
                    'last_cost_price' => $item['purchase_cost']
                ]);
            }

            $request->session()->forget('cart_purchase_list');
            $request->session()->forget('purchase_warehouse_supplier');

            DB::commit();
            return redirect()->route('admin.purchase.index')->with('success', 'Purchase Completed Successfully');

        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Purchase failed: ' . $e->getMessage());
        }
    }*/

	public function store(Request $request)
	{
		$products = session()->get('cart_purchase_list', []);
		if (empty($products)) {
			$request->session()->forget(['cart_purchase_list', 'purchase_warehouse_supplier']);
			return back()->with('error', 'Please add at least one item!');
		}

		try {
			DB::transaction(function () use ($request, $products) {
				// 1. Create Purchase
				$purchase = Purchase::create([
					'supplier_id' => $request->supplier_id,
					'warehouse_id' => $request->warehouse_id,
					'biller_id' => Auth::id(),
					'purchase_date' => $request->purchase_date,
					'reference_no' => $request->reference_no,
					'total_qty' => $request->purchase_total_qty,
					'total_amount' => $request->purchase_total_amount,
					'discount_amount' => $request->discount_amount,
					'net_total_amount' => $request->net_total_amount,
					'paid' => $request->paid,
					'due' => $request->due,
					'status' => $request->status,
					'payment_status' => $request->payment_status,
					'created_by' => Auth::id(),
				]);

				$purchaseItems = [];

				foreach ($products as $p) {
					$purchaseItems[] = [
						'product_id' => $p['product_id'],
						'brand_id' => $p['brand_id'],
						'warehouse_id' => $request->warehouse_id,
						'supplier_id' => $request->supplier_id,
						'purchase_date' => $request->purchase_date,
						'purchase_cost' => $p['price'],
						'expire_date' => $p['product_exp_date'],
						'quantity' => intval($p['quantity']),
						'total_cost' => $p['price'] * $p['quantity'],
						'created_by' => Auth::id(),
						'status' => 3,
					];

					// Stock update (atomic)
					ProductPrice::updateOrCreate(
						['product_id' => $p['product_id'], 'warehouse_id' => $request->warehouse_id],
						[]
					)->increment('quantity', $p['quantity']);

					// Update product cost price (efficient avg calculation)
					$product = Product::find($p['product_id']);
					$oldQty = $product->purchase_item->sum('quantity');
					$oldAvg = $product->cost_price ?? 0;

					$newAvg = ($oldAvg * $oldQty + $p['price'] * $p['quantity']) / max(1, $oldQty + $p['quantity']);
					$product->update([
						'cost_price' => ceil($newAvg),
						'last_cost_price' => $p['price'],
					]);
				}

				$purchase->purchase_items()->createMany($purchaseItems);

				// Supplier Payment
				if ($request->paid > 0) {
					SupplierPayment::create([
						'supplier_id' => $request->supplier_id,
						'purchase_id' => $purchase->id,
						'amount' => $request->paid,
						'paid_by' => $request->payment_gateway,
						'mobile_banking' => $request->transaction_id,
						'note' => "Payment for Purchase #{$purchase->id}",
						'date' => now(),
					]);
				}

				// Clear session only if successful
				session()->forget(['cart_purchase_list', 'purchase_warehouse_supplier']);

				// Dispatch stock update after commit
				DB::afterCommit(function () use ($products) {

				});
			});

			return redirect()->route('admin.purchase.index')->with('success', 'Purchase Completed Successfully');

		} catch (\Throwable $e) {
			return back()->with('error', 'Purchase failed: ' . $e->getMessage());
		}
	}

    public function show($id)
    {
        $purchase_details = Purchase::with(['supplier', 'warehouse', 'purchase_items' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->findOrFail($id);

        $purchase_return = PurchaseReturn::with(['supplier', 'warehouse', 'purchase_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('purchase_id', $id)->get();

        return view('admin.pages.purchases.details', compact('purchase_details', 'purchase_return'));
        // return 'opps';
    }

    public function purchase_modal(Request $request, $id)
    {
        $result =  Purchase::with(['supplier', 'warehouse', 'purchase_items' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->findOrFail($request->id);

        $purchase_return = PurchaseReturn::with(['supplier', 'warehouse', 'purchase_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('purchase_id', $request->id)->get();

        $view = view('admin.pages.purchases.show-modal', compact('result', 'purchase_return'))->render();
        return response()->json(['html' => $view]);
    }

    public function details(Request $request, $id)
    {
        $purchase_details = Purchase::with(['supplier', 'warehouse', 'purchase_items' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->findOrFail($request->id);

        $purchase_return = PurchaseReturn::with(['supplier', 'warehouse', 'purchase_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('purchase_id', $request->id)->get();

        $view = view('admin.pages.purchases.details_for_modal', compact('purchase_details', 'purchase_return'))->render();
        return response()->json(['html' => $view]);
    }

    public function edit(Request $request, $id)
    {
        $request->session()->forget('update_cart_purchase_list');

        $product_details = Purchase::with(['purchase_items' => function ($q) {
            $q->with('product');
        }])->findOrFail($id);

        // $cart_purchase_list = [];
        foreach ($product_details->purchase_items as $item) {
            // return $product;
            $purchase_items[] = array(
                "purchase_item_id" => $item->id,
                "product_id" => $item->product_id,
                "brand_id" => $item->product->brand_id,
                "sku" => $item->product->sku,
                "product_type" => $item->product->product_type,
                "product_size_id" => $item->product->product_size_id,
                "product_color_id" => $item->product->product_color_id,
                "name" => $item->product->name,
                "product_exp_date" => $item->product->product_exp_date,
                "ave_cost_price" => $item->previous_average_cost,
                "price" => $item->purchase_cost,
                "quantity" => $item->quantity
            );


            // array_push($cart_purchase_list, $purchase_items);
            $request->session()->put('update_cart_purchase_list', $purchase_items);
        }
        // return $cart_purchase_list;


        $billers = Auth::user();
        $warehouses = Warehouse::orderBy('id', 'ASC')->get();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();
        return view('admin.pages.purchases.edit', compact('billers', 'warehouses', 'suppliers', 'product_details'));
    }

    //last update
    public function update(Request $request, $id)
    {
        dd('dd', $request->all());
         $request->all();

        $total = $request->sub_total_amount;
        $supplier_id = $request->supplier_id;
        $warehouse_id = $request->warehouse_id;

        $purchases = Purchase::with('purchase_items')->findOrFail($id);

        foreach ($purchases->purchase_items as $item) {

            ProductPrice::where('product_id', $item->product_id)
                ->where('warehouse_id', $item->warehouse_id)
                ->decrement('quantity', $item->quantity);
        }
        // Purchase::where('product_id', $item->product_id)
        //     ->where('warehouse_id', $item->warehouse_id)
        //     ->decrement('quantity', $item->quantity);

        $purchase_item_id = $purchases->purchase_items()->pluck('id')->toArray();
        PurchaseItem::destroy($purchase_item_id);

        $data = Session::get('update_cart_purchase_list');


        foreach ($data as $item) {
            $purchase_item = [
                'purchase_id' => $id,
                'product_id' => $item['product_id'],
                'brand_id' => $item['brand_id'],
                'warehouse_id' => $request->warehouse_id,
                'supplier_id' => $request->supplier_id,
                'purchase_date' => $request->purchase_date,
                'purchase_cost' => $item['price'],
                'expire_date' => $item['product_exp_date'],
                'previous_average_cost' => $item['ave_cost_price'],
                'quantity' => intval($item['quantity']),
                'quantity_received' => intval($item['quantity']),
                'total_cost' => ($item['price']) * $item['quantity'],
                'created_by' => Auth::user()->id,
            ];
            PurchaseItem::create($purchase_item);
        }
        // $purchase = [
        //     'reference_no' => $request->reference_no,
        //     'biller_id' => Auth::user()->id,

        //     'note' => $request->note,
        //     'attachment' => 1,
        //     'payment_term' => $request->payment_term,
        //     'payment_gateway' => $request->payment_gateway,
        //     'transaction_id' => $request->transaction_id,
        //     'payment_status' => $request->payment_status,
        //     'total_qty' => $request->purchase_total_qty,
        //     'total_amount' => $request->purchase_total_amount,
        //     'discount_amount' => $request->discount_amount,
        //     'net_total_amount' => $request->net_total_amount,
        //     'paid' => $request->paid,
        //     'due' => $request->due,
        //     'due_date' => $request->due_date,
        //     'process_by' => Auth::user()->id,
        //     'created_by' => Auth::user()->id,
        //     'status' => $request->status,
        // ];

        $purchase = [
            'reference_no' => $request->reference_no,
            'biller_id' => Auth::user()->id,
            'note' => $request->note,
            'attachment' => 1,
            'payment_term' => $request->payment_term,
            'payment_gateway' => $request->payment_gateway,
            'transaction_id' => $request->transaction_id,
            'payment_status' => $request->payment_status,
            'total_qty' => $request->purchase_total_qty,
            'total_amount' => $request->purchase_total_amount,
            'discount_amount' => $request->discount_amount,
            'net_total_amount' => $request->net_total_amount,
            'paid' => $request->paid,
            'due' => $request->due,
            'due_date' => $request->due_date,
            'process_by' => Auth::user()->id,
            'created_by' => Auth::user()->id,
            'status' => $request->status,
        ];
        // return $purchase;
        Purchase::where('id', $id)->update($purchase);

         // Calculate the total paid amount
        $total_paid_amount = SupplierPayment::where('purchase_id', $id)->sum('amount');
        $update_payment_amount = $request->paid - $total_paid_amount;

        if ($update_payment_amount > 0) {
            $supplier_payment = [
                'supplier_id' => $request->supplier_id,
                'purchase_id' => $id,
                'amount' => $update_payment_amount,
                'paid_by' => $request->payment_gateway,
                'mobile_banking' => $request->transaction_id,
                'note' => "This payment on updated Purchase $id",
                'date' => now(),
                'status' => 1,
            ];
            SupplierPayment::create($supplier_payment);
        }

        // Update payment status based on the paid amount, due amount, and net total amount
            $payment_status = 0; // Default to due
            $net_total_amount = (float) $request->net_total_amount;
            $paid = (float) $request->paid;
            $due = (float) $request->due;

            // Debug logs to verify values
            \Log::info("Net Total Amount: $net_total_amount, Paid: $paid, Due: $due");

            if ($due <= 0) {
                $payment_status = 1; // Fully paid
            } elseif ($paid > 0) {
                $payment_status = 2; // Partially paid
            }

            // Debug log to verify payment status
            \Log::info("Payment Status: $payment_status");

        // Update the payment status in the purchase record
        Purchase::where('id', $id)->update(['payment_status' => $payment_status]);

        // return $update_payment_amount;
        // if ($request->hasfile('attachment')) {
        //     $attachment = $request->file('attachment');
        //     $folder = 'files';
        //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
        // }

        foreach ($data as $item) {
            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $request->warehouse_id)
                ->increment('quantity', $item['quantity']);

            Product::where('id', $item['product_id'])
                ->update(array('last_cost_price' => $item['price']));

            // $quantity = PurchaseItem::select(DB::raw('SUM(quantity) as total_quantity'))
            //     ->where('product_id', $item['product_id'])
            //     ->first();
            // $amount = PurchaseItem::select(DB::raw('SUM(total_cost) as total_amount'))
            //     ->where('product_id', $item['product_id'])
            //     ->first();
            // $averages = ceil($amount->total_amount / $quantity->total_quantity);
            // Product::where('id', $item['product_id'])->update(array('cost_price' => $averages));

        }

        $request->session()->forget('update_cart_purchase_list');
        $request->session()->forget('update_purchase_warehouse_supplier');

        return redirect()->route('admin.purchase.index')
            ->with('success', 'Purchase Update Successfully!!!');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $purchase = Purchase::with('purchase_items')->findOrFail($id);
            $purchase->delete();

            foreach ($purchase->purchase_items as $item) {
                $product = Product::with([
                    'productPrices' => function ($query) use ($item) {
                        $query->where('warehouse_id', $item->warehouse_id);
                    }
                ])->find($item->product_id);

                ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->warehouse_id)
                    ->decrement('quantity', $item->quantity);

                $product_qty = ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->warehouse_id)
                    ->value('quantity');

                $item->delete();
            }
        });

        return redirect()->back()->with('error', 'Purchase Deleted successfully');
    }
    public function expenses()
    {
        return view('admin.pages.purchases.expenses');
    }
    public function add_expenses()
    {
        return view('admin.pages.purchases.create');
    }
    public function purchase_product_details(Request $request, PurchaseCartService $cartService)
    {
        $productId = $request->product_id;
        $warehouseId = $request->warehouse_id;
        $purchaseQuantity = $request->sale_quantity ?? 1;
        $supplierId = $request->supplier_id;
        $purchasePrice = $request->purchase_price;
        $type = $request->type;

        $product = Product::find($productId);
        if (!$product) {
            return response()->json(['data' => 0, 'msg' => 'Product not found!']);
        }

        if ($product->product_type == 4) {
            return response()->json([
                'data' => 0,
                'msg' => 'Medicine products cannot be purchased through regular purchase. Please use SA Medicine Purchase.'
            ]);
        }

        $headerInfo = $cartService->getHeader();
        if (!$headerInfo) {
            $cartService->saveHeader([
                'warehouse_id' => $warehouseId,
                'supplier_id' => $supplierId,
            ]);
        }

        $existingItems = Redis::hgetall($cartService->newPurchaseKey($supplierId));
        $alreadyInCart = isset($existingItems[$productId]);

        if ($alreadyInCart) {
            $existingItem = json_decode($existingItems[$productId], true);
            if ($type == 1) {
                $existingItem['quantity'] = $existingItem['quantity'] + $purchaseQuantity;
            } elseif ($type == 2) {
                $existingItem['quantity'] = $purchaseQuantity;
            }
            $existingItem['price'] = $purchasePrice ?: $existingItem['price'];
            $existingItem['sub_total'] = $existingItem['price'] * $existingItem['quantity'];

            Redis::hset(
                $cartService->newPurchaseKey($supplierId),
                $productId,
                json_encode($existingItem)
            );
        } else {
            $cartService->addToCart($supplierId, $product, $purchasePrice ?: $product->cost_price, $purchaseQuantity);
        }

        $product->last_sl = count($existingItems);
        return response()->json($product);
    }
    public function edit_purchase_product_details(Request $request, PurchaseCartService $cartService)
    {
        $productId = $request->product_id;
        $purchaseQuantity = $request->sale_quantity ?? 1;
        $purchasePrice = $request->purchase_price;
        $purchaseId = $request->purchase_id;

        $product = Product::find($productId);
        if (!$product) {
            return redirect()->route('admin.purchase.create')
                ->with('info', 'Purchase Reset Successfully!');
        }

        if ($product->product_type == 4) {
            return response()->json([
                'data' => 0,
                'msg' => 'Medicine products cannot be purchased through regular purchase. Please use SA Medicine Purchase.'
            ]);
        }

        $existingItems = Redis::hgetall($cartService->editPurchaseKey($purchaseId));
        $alreadyInCart = isset($existingItems[$productId]);

        if ($alreadyInCart) {
            $existingItem = json_decode($existingItems[$productId], true);
            if ($request->type == 1) {
                $existingItem['quantity'] = $existingItem['quantity'] + $purchaseQuantity;
            } elseif ($request->type == 2) {
                $existingItem['quantity'] = $purchaseQuantity;
            }
            $existingItem['price'] = $purchasePrice ?: $existingItem['price'];
            $existingItem['sub_total'] = $existingItem['price'] * $existingItem['quantity'];

            Redis::hset(
                $cartService->editPurchaseKey($purchaseId),
                $productId,
                json_encode($existingItem)
            );
        } else {
            $cartService->addToEditCart($purchaseId, $product, $purchasePrice ?: $product->cost_price, $purchaseQuantity);
        }

        return response()->json($product);
    }
    public function get_total_amount_quantity(Request $request, PurchaseCartService $cartService)
    {
        $headerInfo = $cartService->getHeader();
        $supplierId = $headerInfo['supplier_id'] ?? $request->supplier_id;
        $items = $cartService->getCartItems($supplierId);

        $data['quantity'] = 0;
        $data['amount'] = 0;
        foreach ($items as $item) {
            $data['quantity'] += (int)$item['quantity'];
            $data['amount'] += (int)$item['quantity'] * (int)$item['price'];
        }
        return response()->json($data);
    }
    public function edit_get_total_amount_quantity(Request $request, PurchaseCartService $cartService)
    {
        $purchaseId = $request->purchase_id;
        $items = $cartService->getEditCartItems($purchaseId);

        $data['quantity'] = 0;
        $data['amount'] = 0;
        foreach ($items as $item) {
            $data['quantity'] += (int)$item['quantity'];
            $data['amount'] += (int)$item['quantity'] * (int)$item['price'];
        }
        return response()->json($data);
    }
    public function purchase_cart_product_delete(Request $request, PurchaseCartService $cartService)
    {
        $productId = $request->product_id;
        $headerInfo = $cartService->getHeader();
        $supplierId = $headerInfo['supplier_id'] ?? null;

        if (!$supplierId) {
            return 0;
        }

        $cartService->removeFromCart($supplierId, $productId);
        $items = $cartService->getCartItems($supplierId);
        return response()->json(array_values($items));
    }

    public function edit_purchase_cart_product_delete(Request $request, PurchaseCartService $cartService)
    {
        $productId = $request->product_id;
        $purchaseId = $request->purchase_id;

        if (!$purchaseId) {
            return 0;
        }

        $cartService->removeFromEditCart($purchaseId, $productId);
        $items = $cartService->getEditCartItems($purchaseId);
        return response()->json(array_values($items));
    }

    public function updatePurchaseCartItem(Request $request, PurchaseCartService $cartService)
    {
        $supplierId = $request->supplier_id;
        $productId = $request->product_id;
        $purchasePrice = $request->purchase_price;
        $quantity = $request->quantity;
        $batchNo = $request->batch_no;
        $expDate = $request->exp_date;

        try {
            $invoice = $cartService->updateCart($supplierId, $productId, $purchasePrice, $quantity, $batchNo, $expDate);
        } catch (\RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }

        return response()->json([
            'success' => true,
            'invoice_amount' => $invoice,
            'product_id' => $productId,
            'sub_total' => (float) $purchasePrice * (float) $quantity,
        ]);
    }

    public function editUpdatePurchaseCartItem(Request $request, PurchaseCartService $cartService)
    {
        $purchaseId = $request->purchase_id;
        $productId = $request->product_id;
        $purchasePrice = $request->purchase_price;
        $quantity = $request->quantity;
        $batchNo = $request->batch_no;
        $expDate = $request->exp_date;

        try {
            $invoice = $cartService->updateEditCart($purchaseId, $productId, $purchasePrice, $quantity, $batchNo, $expDate);
        } catch (\RuntimeException $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        }

        return response()->json([
            'success' => true,
            'invoice_amount' => $invoice,
            'product_id' => $productId,
            'sub_total' => (float) $purchasePrice * (float) $quantity,
        ]);
    }

    public function printPurchase($id)
    {
        $result =  Purchase::with(['supplier', 'warehouse', 'purchase_items' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->findOrFail($id);

        $purchase_return = PurchaseReturn::with(['supplier', 'warehouse', 'purchase_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('purchase_id', $id)->get();

        //$view = view('admin.pages.purchases.show-modal', compact('result', 'purchase_return'))->render();
       // return response()->json(['html' => $view]);
		return view('admin.pages.purchases.printpurchase', compact('result','purchase_return'));
    }
	public function generatePDF($id)
    {
        $purchase_details = Purchase::with(['warehouse', 'purchase_items' => function ($query) {
            $query->with('product');
        }],)->findOrFail($id);
        view()->share('purchase_details', $purchase_details);
        $pdf = PDF::loadView('admin.pages.purchases.myPDF', $purchase_details);

        return $pdf->download('Purchase-' . $purchase_details->purchase_date . '-' . $purchase_details->id . '.pdf');
    }

    public function paymnent_histroy(Request $request, $id)
    {
        $result =  SupplierPayment::where('purchase_id', $request->id)->get();
        $view = view('admin.pages.purchases.payment-histroy', compact('result'))->render();
        return response()->json(['html' => $view]);
    }

    //last update
    // public function purchase_payment(Request $request)
    // {
    //     // return $request->all();
    //     $old_due_amount = $request->old_due_amount;
    //     $amount = $request->amount;
    //     $paid_amount = $request->paid_amount;
    //     $total_amount = $request->total_amount;
    //     $present_due = $old_due_amount - $amount;
    //     $present_paid = $paid_amount + $amount;
    //     $payment_status = '';

    //     if ($request->total_amount == $present_paid) {
    //         // Paid
    //         $payment_status = 1;
    //     } elseif ($request->total_amount == $present_due) {
    //         // Due
    //         $payment_status = 0;
    //     } else {
    //         // Partial
    //         $payment_status = 2;
    //     }

    //     $purchase_payment = [
    //         'due' => $present_due,
    //         'paid' => $present_paid,
    //         'payment_status' => $payment_status,
    //         // 'id' =>$request->purchase_id,
    //     ];
    //     return $purchase_payment;


    //     Purchase::where('id', $request->purchase_id)->update($purchase_payment);

    //     $purchase_payment = [
    //         'supplier_id' => $request->supplier_id,
    //         'purchase_id' => $request->purchase_id,
    //         'amount' => $request->amount,
    //         'date' => $request->date,
    //         'reference_no' => $request->reference_no,
    //         'paid_by' => $request->paid_by,
    //         'pcc_no' => $request->pcc_no,
    //         'pcc_holder' => $request->pcc_holder,
    //         'phone' => $request->phone,
    //         'cheque_no' => $request->cheque_no,
    //         'mobile_banking' => $request->mobile_banking,
    //         'attachment' => $request->attachment,
    //         'note' => $request->note,
    //         'status' => 1,
    //     ];
    //     SupplierPayment::create($purchase_payment);
    //     return redirect()->back()->with('success', 'Payment  successfully!');
    // }


public function purchase_payment(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric|min:1'
    ]);

    try {

        DB::transaction(function () use ($request) {

            $purchase = Purchase::lockForUpdate()->findOrFail($request->purchase_id);

            $amount = (float) $request->amount;

            $currentDue = (float) $purchase->due;
            $currentPaid = (float) $purchase->paid;

            // Prevent overpayment
            if ($amount > $currentDue) {
                throw new \Exception('Payment amount exceeds due amount.');
            }

            $present_due = $currentDue - $amount;
            $present_paid = $currentPaid + $amount;

            $payment_status = 0;

            if ($present_due <= 0) {
                $payment_status = 1;
            } elseif ($present_paid > 0) {
                $payment_status = 2;
            }

            $purchase->update([
                'due' => $present_due,
                'paid' => $present_paid,
                'payment_status' => $payment_status,
            ]);

            SupplierPayment::create([
                'supplier_id' => $request->supplier_id,
                'purchase_id' => $request->purchase_id,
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
            ]);
        });

        return redirect()->back()->with('success', 'Payment successfully!');

    } catch (\Exception $e) {

        return redirect()->back()->with('error', $e->getMessage());
    }
}


    public function get_paymnent_histroy(Request $request, $id)
    {
        $result = Purchase::findOrFail($request->id);
        return response()->json($result);
    }

	public function editPayments(Request $request, Purchase $purchase)
    {
        if ($request->ajax()) {
            $payments = SupplierPayment::where('purchase_id', $purchase->id)
                    ->where('supplier_id', $purchase->supplier_id)
                    ->orderBy('id', 'desc')
                    ->get();


            return response()->json([
                'html' => view('admin.pages.purchases.edit-payments', [
                    'supplier' => $purchase->supplier,
                    'payments' => $payments,
                    'purchase' => $purchase
                ])->render()
            ]);
        }
    }


    public function updatePayments(Request $request, )
    {
        // return $request->all();

        // Validate the request data
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'payments' => 'required|array',
            'payments.*.date' => 'required|date',
            'payments.*.amount' => 'required|numeric',
        ]);

        // return $validated;

        $supplierId = $request->supplier_id;
        $paymentsData = $request->payments;

        $supplier = Supplier::findOrFail($supplierId);
        $purchase = Purchase::where('supplier_id', $supplier->id)
                ->orderBy('id', 'desc')
                ->first();

        DB::beginTransaction();
        try {
            $totalAdjustment = 0;
            $deletedPaymentsTotal = 0;

            foreach ($paymentsData as $paymentId => $payment) {
                $originalPayment = SupplierPayment::find($paymentId);

                if (isset($payment['delete']) && $payment['delete'] == 1) {
                    $deletedPaymentsTotal += $originalPayment->amount;
                    $originalPayment->delete();
                } else {
                    $amountDifference = $payment['amount'] - $originalPayment->amount;
                    $totalAdjustment += $amountDifference;

                    $originalPayment->update([
                        'amount' => $payment['amount'],
                        'date' => $payment['date'],
                    ]);
                }
            }

            $netChange = $totalAdjustment - $deletedPaymentsTotal;
            $purchase->paid += $netChange;

            if ($purchase->paid < 0) {
                $purchase->paid = 0;
            }

            $purchase->due = $purchase->total - $purchase->paid;

            if ($purchase->paid > $purchase->total) {
                $purchase->due = $purchase->total - $purchase->paid;
            }

            $purchase->save();
            DB::commit();

            // Check if the request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Payments updated successfully!',
                    'redirect' => url()->previous()
                ]);
            }

            return redirect()->back()->with('success', 'Payments updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error updating payments: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Error updating payments: ' . $e->getMessage());
        }
    }
}
