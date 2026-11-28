<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturn;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;


class PurchaseReturnController extends Controller
{
    function __construct()
    {
        // Purchase Return Permissions
        $this->middleware('permission:purchase-return-list|purchase-return-create|purchase-return-edit|purchase-return-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:purchase-return-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:purchase-return-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:purchase-return-delete', ['only' => ['destroy']]);

        // Single Product Purchase Return Permission
        $this->middleware('permission:add-purchase-return-by-single-product', ['only' => ['add_purchase_return_by_single_product']]);
    }
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 10;
        $keyword = $request->keyword;
        $warehouse_id = $request->warehouse_id;
        $supplier_id = $request->supplier_id;
        $warehouses = Warehouse::all();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();

        $returns_purchases = PurchaseReturn::with('purchase_return_item', 'order', 'supplier', 'warehouse', 'user')
            ->orderBy('id', 'DESC')
            ->WithFilters($keyword, $warehouse_id, $supplier_id)
            ->paginate($per_page)
            ->withQueryString();

        return view('admin.pages.purchase_return.index', compact(
            'returns_purchases',
            'suppliers',
            'warehouses',
            'per_page',
            'keyword',
            'warehouse_id',
            'supplier_id'
        ));
    }

    public function create(Request $request)
    {
        return response()->make(
            'Old Route, please use new route:
        <a href="' . route('admin.purchase.return.invoice') . '">
            Go to new route
        </a>',
            410
        );
        // $purchase_id = $request->id;
        // $purchase = Purchase::where('id', $purchase_id)
        // ->where('edit_status', 1)
        // ->first();
        // $supplier_payments = SupplierPayment::where('status', 1)->get();

        $request->session()->forget('return_purchase_data');
        $billers = Auth::user();
        return view('admin.pages.purchase_return.add', compact('billers'));
    }

    public function add_purchase_return_by_single_product(Request $request)
    {
        // $request->session()->forget('purchase_product_return_list');
        // $request->session()->forget('purchase_warehouse_supplier');

        $billers = Auth::user();

        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();
        $suppliers = Supplier::orderBy('name', 'ASC')->get();

        return view('admin.pages.purchase_return.add_single_product', compact('warehouses', 'suppliers', 'billers'));
    }

    public function add_purchase_return_byId(Request $request, $id)
    {

        $request->session()->forget('return_purchase_data');

        $purchase_details = Purchase::with(['warehouse', 'supplier', 'purchase_items' => function ($q) {
            $q->with(['product']);
        }])->find($id);


        foreach ($purchase_details->purchase_items as $item) {


            $return_item_list[] = array(
                "purchase_id" => $purchase_details->id,
                "warehouse_id" => $item->warehouse_id,
                "supplier_id" => $purchase_details->supplier_id,

                "product_id" => $item->product_id,
                "product_name" => $item->product->name,
                "product_sku" => $item->product->sku,

                "previous_average_cost" => $item->previous_average_cost,
                "purchase_cost" => $item->purchase_cost,

                "expire_date" => $item->expire_date,
                "purchase_date" => $item->purchase_date,

                "old_qty" => $item->quantity,
                "quantity" => $item->quantity,
                "total_cost" => $item->total_cost,
            );
        }

        $data['warehouseId'] = $purchase_details->warehouse_id;
        $data['warehouseName'] = $purchase_details->warehouse->name;
        $data['supplierId'] = $purchase_details->supplier_id;
        $data['supplierName'] = $purchase_details->supplier->name;
        $data['referenceNo'] = $purchase_details->reference_no;
        $data['total_qty'] = $purchase_details->total_qty;
        $data['total_amount'] = $purchase_details->total_amount;

        $request->session()->put('return_purchase_data', $return_item_list);
        // return $purchase_details;

        $purchase_details =  $request->session()->get('return_purchase_data');

        $billers = Auth::user();

        return view('admin.pages.purchase_return.add_by_prs_id', compact('purchase_details', 'data', 'billers'));
    }

    public function store(Request $request)
    {
        /* -----------------------------------------------------------------
		 | 1. Validate the incoming request
		 * ----------------------------------------------------------------- */
        $validated = $request->validate([
            'delete_check'          => 'required|array',
            'product_id'            => 'required|array',
            'purchase_return_date'  => 'required|date',
            'biller_id'             => 'required|integer',
            'quantity'              => 'required|array',
            'quantity.*'            => 'numeric|min:1',

            /* additional arrays referenced later in the code */
            'purchase_cost'             => 'required|array',
            'purchase_cost.*'           => 'numeric|min:0',
            'previous_average_cost'     => 'nullable|array',
            'previous_average_cost.*'   => 'numeric|min:0',

            'expire_date'               => 'nullable|array',
            'expire_date.*'             => 'nullable|date',

            'purchase_date'             => 'nullable|array',
            'purchase_date.*'           => 'nullable|date',

            /* optional payment‑adjustment fields */
            'amount'        => 'nullable|array',
            'amount.*'      => 'numeric|min:0',
            'purchase_id'   => 'nullable|array',
            'purchase_id.*' => 'integer',
            'payment_id'    => 'nullable|array',
            'payment_id.*'  => 'integer',
            'note'          => 'nullable|string|max:255',
            'reference_no'  => 'nullable|string|max:191',
            'purchase_return_note' => 'nullable|string',
        ]);

        /* -----------------------------------------------------------------
		 | 2. Fetch and verify session data created on the “return” screen
		 * ----------------------------------------------------------------- */
        $returnPurchaseData = $request->session()->get('return_purchase_data');

        if (!$returnPurchaseData || !isset($returnPurchaseData[0])) {
            return redirect()
                ->route('admin.purchase.index')
                ->with('error', 'Invalid session data.');
        }

        /* -----------------------------------------------------------------
		 | 3. Build the items array and accumulate totals
		 * ----------------------------------------------------------------- */
        $returnItems   = [];
        $totalQty      = 0;
        $totalAmount   = 0;
        $update_stocks = [];
        foreach ($request->delete_check as $deleteProductId) {
            $key = array_search($deleteProductId, $request->product_id, true);

            // Skip if product not found in array or qty invalid
            if ($key === false || ($request->quantity[$key] ?? 0) <= 0) {
                continue;
            }

            /* ---- 3a. Ensure enough stock in the warehouse ---- */
            $availableQty = ProductPrice::where('product_id', $deleteProductId)
                ->where('warehouse_id', $returnPurchaseData[0]['warehouse_id'])
                ->value('quantity');

            if ($request->quantity[$key] > $availableQty) {
                return back()->withInput()->withErrors([
                    'quantity' => "Quantity exceeds available stock for product ID {$deleteProductId}."
                ]);
            }

            /* ---- 3b. Calculate totals & push into $returnItems ---- */
            $itemQty   = $request->quantity[$key];
            $unitCost  = $request->purchase_cost[$key];          // validated numeric
            $itemTotal = $unitCost * $itemQty;

            $returnItems[] = [
                'warehouse_id'          => $returnPurchaseData[0]['warehouse_id'],
                'supplier_id'           => $returnPurchaseData[0]['supplier_id'],
                'product_id'            => $deleteProductId,
                'previous_average_cost' => $request->previous_average_cost[$key] ?? null,
                'purchase_cost'         => $unitCost,
                'expire_date'           => $request->expire_date[$key]   ?? null,
                'purchase_date'         => $request->purchase_date[$key] ?? null,
                'quantity'              => $itemQty,
                'total_cost'            => $itemTotal,
            ];

            $totalQty    += $itemQty;
            $totalAmount += $itemTotal;
        }

        if (empty($returnItems)) {
            return back()->with('error', 'No valid products selected for return.');
        }

        /* -----------------------------------------------------------------
		 | 4. Perform all DB writes inside a single transaction
		 * ----------------------------------------------------------------- */
        DB::beginTransaction();

        try {
            /* ---- 4a. Create purchase return master record ---- */
            $purchaseReturn = PurchaseReturn::create([
                'purchase_id'          => $returnPurchaseData[0]['purchase_id'],
                'biller_id'            => $request->biller_id,
                'warehouse_id'         => $returnPurchaseData[0]['warehouse_id'],
                'supplier_id'          => $returnPurchaseData[0]['supplier_id'],
                'purchase_return_date' => $request->purchase_return_date,
                'reference_no'         => $request->reference_no ?? $this->generateReferenceNo(),
                'purchase_return_note' => $request->purchase_return_note,
                'total_qty'            => $totalQty,
                'total_amount'         => $totalAmount,
                'created_by'           => Auth::id(),
            ]);

            /* ---- 4b. Insert the individual return‑item rows ---- */
            $purchaseReturn->purchase_return_item()->createMany($returnItems);

            /* ---- 4c. Inventory and PurchaseItem updates ---- */
            foreach ($returnItems as $item) {

                /*  Inventory (ProductPrice)  */
                $priceRow = ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->lockForUpdate()
                    ->first();

                if ($priceRow) {
                    $priceRow->quantity = max(0, $priceRow->quantity - $item['quantity']);
                    $priceRow->save();
                }

                /*  Original PurchaseItem  */
                $purchaseItem = PurchaseItem::where('purchase_id', $returnPurchaseData[0]['purchase_id'])
                    ->where('product_id', $item['product_id'])
                    ->lockForUpdate()
                    ->first();

                if ($purchaseItem) {
                    $purchaseItem->quantity        = max(0, $purchaseItem->quantity - $item['quantity']);
                    $purchaseItem->total_cost      = max(0, $purchaseItem->total_cost - $item['total_cost']);
                    $purchaseItem->return_quantity += $item['quantity'];
                    $purchaseItem->status          = ($purchaseItem->quantity == 0) ? 0 : 2;
                    $purchaseItem->save();
                }
            }

            $purchase = Purchase::lockForUpdate()->findOrFail($returnPurchaseData[0]['purchase_id']);

            $purchase->total_qty   = max(0, $purchase->total_qty   - $totalQty);
            $purchase->total_amount = max(0, $purchase->total_amount - $totalAmount);
            $purchase->due         = max(0, $purchase->due         - $totalAmount);
            $purchase->status      = ($purchase->total_qty == 0) ? 0 : 2;
            $purchase->save();

            /* ---- 4e. Optional: adjust existing SupplierPayments ---- */
            if (
                $totalAmount > 0 &&
                $request->filled('payment_id') &&
                is_array($request->payment_id)
            ) {
                $totalAdjustment = 0;

                foreach ($request->payment_id as $idx => $paymentId) {
                    $newAmount = $request->amount[$paymentId];
                    if ($newAmount === null) {
                        continue;   // nothing to adjust for this row
                    }

                    $supplierPayment = SupplierPayment::lockForUpdate()->find($paymentId);
                    if (!$supplierPayment) {
                        continue;   // skip non‑existent records
                    }

                    $original = $supplierPayment->amount;
                    $supplierPayment->update([
                        'amount' => $newAmount,
                        'note'   => $request->note ?? 'Adjusted for purchase return',
                    ]);

                    $totalAdjustment += ($original - $newAmount); // positive if reduced
                }

                // Re‑calculate Purchase.paid + due
                $purchase->paid = max(0, $purchase->paid - $totalAdjustment);
                $purchase->due  = max(0, $purchase->grand_total - $purchase->paid);
                $purchase->edit_status = 0;
                $purchase->save();
            }

            DB::commit();

            /* ---- 4f. Clear the session slice used on the wizard page ---- */
            $request->session()->forget('return_purchase_data');

            return redirect()
                ->route('admin.purchase.index')
                ->with('success', 'Purchase return successfully processed!');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    protected function isOutOfStock($priceRow): bool
    {
        return (int) $priceRow->quantity <= 0;
    }


    // Helper function to generate reference number
    private function generateReferenceNo()
    {
        return 'PR-' . date('Ymd') . '-' . strtoupper(Str::random(4));
    }



    /*public function store(Request $request)
    {
        return $request->all();
		//return $request->delete_check;
        if ($request->delete_check) {

           $return_purchase_data = $request->session()->get('return_purchase_data');
            // $grand_total_amount = 0;
            $return_items = [];
            foreach ($request->delete_check as $products) {
				foreach($request->product_id as $product_id){
					if($products == $product_id){
						$return_item = [
						'warehouse_id' => $return_purchase_data[0]['warehouse_id'],
						'supplier_id' => $return_purchase_data[0]['supplier_id'],
						"product_id" => $request->product_id[$key],

						"previous_average_cost" => $request->previous_average_cost[$key],
						"purchase_cost" => $request->purchase_cost[$key],

						"expire_date" => $request->expire_date[$key],
						"purchase_date" => $request->purchase_date[$key],

						"quantity" => $request->quantity[$key],
						"total_cost" => $request->total_cost[$key],
					];
					array_push($return_items, $return_item);
					}

				}

                // $grand_total_amount += $request->total_cost[$key];


            $purchase_return = [
                'purchase_id' => $return_purchase_data[0]['purchase_id'],
                'biller_id' => $request->biller_id,
                'warehouse_id' => $return_purchase_data[0]['warehouse_id'],
                'supplier_id' => $return_purchase_data[0]['supplier_id'],

                'purchase_return_date' => $request->purchase_return_date,
                'reference_no' => $request->reference_no,
                'purchase_return_note' => $request->purchase_return_note,
                'payment_term' => $request->payment_term,
                'payment_gateway' => $request->payment_gateway,
                'transaction_id' => $request->transaction_id,

                'total_qty' => $request->totalQuantity,
                'total_amount' => $request->grand_total_amount,
                'created_by' => Auth::user()->id,
                // 'return_items'=>$return_items,
            ];


            $created_PurchaseReturn = PurchaseReturn::create($purchase_return);
            $created_PurchaseReturn->purchase_return_item()->createMany($return_items);
			}
            // return $created_PurchaseReturn;
            // return $return_purchase_data;
            foreach ($return_items as $item) {
                // return $item['total_cost'];
                ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->decrement('quantity', $item['quantity']);

                PurchaseItem::where('purchase_id', $item['purchase_id'])
                    ->where('product_id', $item['product_id'])
                    ->decrement('quantity', $item['quantity']);

                PurchaseItem::where('purchase_id', $item['purchase_id'])
                    ->where('product_id', $item['product_id'])
                    ->decrement('total_cost', $item['total_cost']);

                PurchaseItem::where('purchase_id', $item['purchase_id'])
                    ->where('product_id', $item['product_id'])
                    ->increment('return_quantity', $item['quantity']);


                // return $quantity['old_qty'];

                if ($item['old_qty'] == $item['quantity']) {
                    // status 0 mean full return
                    PurchaseItem::where('purchase_id', $item['purchase_id'])
                        ->where('product_id', $item['product_id'])
                        ->update(array('status' => 0));
                }
                if ($item['old_qty'] > $item['quantity']) {
                    // status 2 mean partial return
                    PurchaseItem::where('purchase_id', $item['purchase_id'])
                        ->where('product_id', $item['product_id'])
                        ->update(array('status' => 2));
                }

                // $amount = PurchaseItem::select(DB::raw('SUM(total_cost) as total_amount'))
                //     ->where('product_id', $item['product_id'])
                //     ->first();
                // if ($quantity->total_quantity > 0) {
                //     $averages = ceil($amount->total_amount / $quantity->total_quantity);
                // } else {
                //     $averages = ceil($amount->total_amount);
                // }

                // Product::where('id', $item['product_id'])->update(array('cost_price' => $averages));
            }

            if ($purchase_return['total_qty'] > 0) {

                $prs = Purchase::find($purchase_return['purchase_id']);

                if ($prs->total_qty == $purchase_return['total_qty']) {
                    Purchase::where('id', $purchase_return['purchase_id'])
                        ->update(array('status' => 0));
                } elseif ($prs->total_qty > $purchase_return['total_qty']) {
                    Purchase::where('id', $purchase_return['purchase_id'])
                        ->update(array('status' => 2));
                } else {
                    Purchase::where('id', $purchase_return['purchase_id'])
                        ->update(array('status' => 3));
                }

                Purchase::where('id', $purchase_return['purchase_id'])
                    ->decrement('total_qty', $purchase_return['total_qty']);
            }

            if ($purchase_return['total_amount'] > 0) {

                Purchase::where('id', $purchase_return['purchase_id'])
                    ->decrement('total_amount', $purchase_return['total_amount']);

                Purchase::where('id', $purchase_return['purchase_id'])
                    ->decrement('due', $purchase_return['total_amount']);
            }
        }

        $request->session()->forget('return_purchase_data');

        return redirect()->route('admin.purchase.index')->with('success', 'Purchase Return Successfully!!!');
    }*/

    public function show($id)
    {
        $purchase_return_details = PurchaseReturn::with(['purchase_return_item' => function ($query) {
            $query->with('product');
        }, 'warehouse', 'supplier'])->findOrFail($id);
        return view('admin.pages.purchase_return.details', compact('purchase_return_details'));
    }

    public function edit(PurchaseReturn $purchaseReturn)
    {
        //
    }


    public function update(Request $request, PurchaseReturn $purchaseReturn)
    {
        //
    }

    public function destroy($id)
    {
        $purchaseReturn = PurchaseReturn::with('purchase_return_item')->findOrFail($id);

        foreach ($purchaseReturn->purchase_return_item as $item) {

            ProductPrice::where('product_id', $item->product_id)
                ->where('warehouse_id', $item->warehouse_id)
                ->increment('quantity', $item->quantity);

            PurchaseItem::where('purchase_id', $purchaseReturn->purchase_id)
                ->where('product_id', $item->product_id)
                ->increment('quantity', $item->quantity);

            PurchaseItem::where('purchase_id', $purchaseReturn->purchase_id)
                ->where('product_id', $item->product_id)
                ->increment('total_cost', $item->total_cost);

            PurchaseItem::where('purchase_id', $purchaseReturn->purchase_id)
                ->where('product_id', $item->product_id)
                ->decrement('return_quantity', $item->quantity);


            // status 1 mean pending
            PurchaseItem::where('purchase_id', $purchaseReturn->purchase_id)
                ->update(array('status' => 1));

            // $amount = PurchaseItem::select(DB::raw('SUM(total_cost) as total_amount'))
            //     ->where('product_id', $item->product_id)
            //     ->first();
            // $averages = ceil($amount->total_amount / $quantity->total_quantity);\
            // Product::where('id', $item->product_id)->update(array('cost_price' => $averages));

        }
        // return $purchaseReturn->total_qty;
        Purchase::where('id', $purchaseReturn->purchase_id)
            ->increment('total_qty', $purchaseReturn->total_qty);

        Purchase::where('id', $purchaseReturn->purchase_id)
            ->increment('total_amount', $purchaseReturn->total_amount);

        Purchase::where('id', $purchaseReturn->purchase_id)
            ->increment('due', $purchaseReturn->total_amount);

        $prsRtrn = PurchaseReturn::where('purchase_id', $purchaseReturn->purchase_id)
            ->first();
        if ($prsRtrn) {
            Purchase::where('id', $purchaseReturn->purchase_id)
                ->update(array('status' => 0));
        } else {
            Purchase::where('id', $purchaseReturn->purchase_id)
                ->update(array('status' => 1));
        }



        PurchaseReturn::destroy($id);
        return redirect()->back()->with('error', 'Purchase Return Deleted successfully!');
    }

    //old code for search purchase for return
    // public function search_purchase_for_return(Request $request)
    // {
    //     $product_purchases = [];
    //     $search_result = $request->term;
    //     if ($search_result != "") {
    //         $result =  explode('-', $search_result);
    //     }
    //     // $search_result = ltrim($search_result,'0'); //it's also working
    //     $search_result = intval($result[2]);

    //     // Check if a purchase return exists for the given purchase ID
    //     if (PurchaseReturn::where('purchase_id', $search_result)->exists()) {
    //         $purchase = "Already added this purchase";
    //         $results[] = array('value' => $purchase, 'data' => 0);
    //         return response()->json($results);
    //     }

    //     // if ($product_return) {
    //         // $purchase = "Already added this purchase";
    //         // $results[] = array('value' =>  $purchase, 'data' => 0);
    //         // return response()->json($results);
    //     // } else {
    //         $product_purchases = Purchase::select("id")
    //             ->where('id', 'LIKE', "%$search_result%")
    //             ->where('payment_status', '!=', 1)
    //             ->get();

    //         if ($product_purchases->isEmpty() && $product_purchases->edit_status == 1) {
    //             $purchase = "Order Not Found or Already paid.Contact with admin";
    //             $results[] = array('value' =>  $purchase, 'data' => 0);
    //             return response()->json($results);
    //         } else {
    //             foreach ($product_purchases as $item) {
    //                 $extrastr = $item->id;

    //                 if (strlen($item->id) < 6) {
    //                     $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
    //                 }

    //                 $purchase =  'PRC' . '-' . date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->id;
    //                 $results[] = array('value' =>  $purchase, 'data' => $item->id);
    //             }
    //             return  response()->json($results);
    //         //}
    //     }
    // }


    // public function return_purchase_details(Request $request)
    // {
    //     if ($request->id != 0) {
    //         $purchase_details = Purchase::with(['warehouse', 'supplier', 'purchase_items' => function ($q) {
    //             $q->with(['product']);
    //         }])->find($request->id);


    //         foreach ($purchase_details->purchase_items as $item) {

    //             $productPrice = ProductPrice::where('product_id', $item->product_id)
    //                 ->where('warehouse_id', $item->warehouse_id)->first();

    //             if ($productPrice->quantity < $item->quantity) {
    //                 $max_qty = $productPrice->quantity;
    //             } else {
    //                 $max_qty = $item->quantity;
    //             }

    //             $return_item_list[] = array(
    //                 "purchase_id" => $purchase_details->id,
    //                 "warehouse_id" => $item->warehouse_id,
    //                 "supplier_id" => $purchase_details->supplier_id,

    //                 "product_id" => $item->product_id,
    //                 "product_name" => $item->product->name,
    //                 "product_sku" => $item->product->sku,

    //                 "previous_average_cost" => $item->previous_average_cost,
    //                 "purchase_cost" => $item->purchase_cost,

    //                 "expire_date" => $item->expire_date,
    //                 "purchase_date" => $item->purchase_date,

    //                 "max_qty" => $max_qty,
    //                 "old_qty" => $item->quantity,
    //                 "quantity" => $item->quantity,
    //                 "total_cost" => $item->total_cost,
    //             );
    //         }

    //         $data['warehouseId'] = $purchase_details->warehouse_id;
    //         $data['warehouseName'] = $purchase_details->warehouse->name;
    //         $data['supplierId'] = $purchase_details->supplier_id;
    //         $data['supplierName'] = $purchase_details->supplier->name;

    //         $request->session()->put('return_purchase_data', $return_item_list);
    //         // return $purchase_details;

    //         $purchase_details =  $request->session()->get('return_purchase_data');



    //         $view = view('admin.pages.purchase_return.return-list', compact('purchase_details'))->render();
    //         return response()->json(['html' => $view, 'data' => $data]);
    //     } else {
    //         return 'Order Not Found!!!';
    //     }
    // }


    public function search_purchase_for_return(Request $request)
    {
        $search_result = $request->term;

        if ($search_result != "") {
            $result = explode('-', $search_result);
            $purchase_id = intval(end($result));
        }

        // Check if already returned
        // if (PurchaseReturn::where('purchase_id', $purchase_id)->exists()) {
        //     return response()->json([['value' => "Already added this purchase", 'data' => 0]]);
        // }

        // Get the purchase
        $purchase = Purchase::where('id', $purchase_id)
            ->where('payment_status', '!=', 1)
            ->first();

        if (!$purchase) {
            $checkPurchase = Purchase::where('id', $purchase_id)->first();

            if ($checkPurchase && $checkPurchase->edit_status == 1) {
                return response()->json([[
                    'value' => "This order needs editing. Do you want to proceed?",
                    'needs_confirmation' => true,
                    'purchase_id' => $purchase_id,
                    'has_edit_status' => true
                ]]);
            } else {
                return response()->json([['value' => "Order Not Found or Already paid. Contact with admin", 'data' => 0]]);
            }
        }

        // Format normal response
        return response()->json([[
            'value' => 'PRC-' . date('Ymd', strtotime($purchase->purchase_date)) . '-' . str_pad($purchase->id, 6, '0', STR_PAD_LEFT),
            'data' => $purchase->id,
            'needs_confirmation' => false
        ]]);
    }

    public function return_purchase_details(Request $request)
    {
        $billers = Auth::user();

        if ($request->id != 0) {
            $purchase = Purchase::with(['warehouse', 'supplier_payment', 'purchase_items.product'])
                ->find($request->id);

            if (!$purchase) {
                return response()->json(['error' => 'Order Not Found!!!']);
            }

            // Get supplier payments if edit_status is 1
            $supplier_payments = [];
            $payment_view = '';
            $supplier_payments_view = '';

            if ($purchase->edit_status == 1) {
                // Get payments for this specific purchase
                $supplier_payments = SupplierPayment::where('purchase_id', $request->id)
                    ->orderBy('created_at', 'desc')
                    ->get();

                $payment_view = view('admin.pages.purchase_return.supplier-payments', [
                    'supplier_payments' => $supplier_payments,
                    'billers' => $billers,
                    'title' => 'Payments for this Purchase'
                ])->render();

                // Get all payments for this supplier
                $supplier_payments = SupplierPayment::where('purchase_id', $request->id)
                    ->get();
                $supplier_payments_view = view('admin.pages.purchase_return.supplier-payments', [
                    'supplier_payments' => $supplier_payments,
                    'billers' => $billers,
                    'title' => 'All Payments History for this Supplier'
                ])->render();
            }

            // Prepare items data
            $items = [];
            foreach ($purchase->purchase_items as $item) {
                $productPrice = ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->warehouse_id)
                    ->first();

                $max_qty = ($productPrice && $productPrice->quantity < $item->quantity)
                    ? $productPrice->quantity
                    : $item->quantity;

                $items[] = [
                    "purchase_id" => $purchase->id,
                    "warehouse_id" => $item->warehouse_id,
                    "supplier_id" => $purchase->supplier_id,
                    "product_id" => $item->product_id,
                    "product_name" => $item->product->name ?? '',
                    "product_sku" => $item->product->sku ?? '',
                    "previous_average_cost" => $item->previous_average_cost,
                    "purchase_cost" => $item->purchase_cost,
                    "expire_date" => $item->expire_date,
                    "purchase_date" => $item->purchase_date,
                    "max_qty" => $max_qty,
                    "old_qty" => $item->quantity,
                    "quantity" => $item->quantity,
                    "total_cost" => $item->total_cost,
                ];
            }

            $request->session()->put('return_purchase_data', $items);

            return response()->json([
                'html' => view('admin.pages.purchase_return.return-list', [
                    'purchase_details' => $items,
                    'purchase' => $purchase
                ])->render(),
                'supplier_payments_html' => $supplier_payments_view,
                'data' => [
                    'warehouseId' => $purchase->warehouse_id,
                    "purchase_id" => $purchase->id,
                    'warehouseName' => $purchase->warehouse->name ?? '',
                    'supplierId' => $purchase->supplier_id,
                    'supplierName' => $purchase->supplier->name ?? '',
                    'supplierPayment' => $purchase->supplier_payment->amount ?? '',
                    'edit_status' => $purchase->edit_status
                ],
                'edit_status' => $purchase->edit_status
            ]);
        }
        return response()->json(['error' => 'Order Not Found!!!']);
    }

    public function purchaseReturnTotalAmount(Request $request)
    {
        $return_list =   $request->session()->get('return_purchase_data');

        $data['quantity'] = 0;
        $data['amount'] = 0;
        foreach ($return_list as $key => $value) {

            $data['quantity'] +=  $value['quantity'];
            $data['amount'] +=  $value['total_cost'];
        }
        return response()->json($data);
    }

    public function return_purchase_details_updated(Request $request)
    {
        $product_id = $request->product_id;
        $quantity = $request->return_quantity;

        $purchase_details = $request->session()->get('return_purchase_data');
        if (!$purchase_details) {
            return response()->json(['error' => 'Session data not found.'], 400);
        }

        $cart_return_lists = [];
        foreach ($purchase_details as $returnItem) {
            $productPrice = ProductPrice::where('product_id', $returnItem['product_id'])
                ->where('warehouse_id', $returnItem['warehouse_id'])
                ->first();

            $max_qty = $productPrice->quantity;
            //< $returnItem['quantity'] ? $productPrice->quantity : $returnItem['quantity'];

            if ($returnItem['product_id'] == $product_id) {
                $return_total_amount = $quantity * $returnItem['purchase_cost'];
                $returnItem['quantity'] = $quantity;
                $returnItem['total_cost'] = $return_total_amount;
            }

            $returnItem['max_qty'] = $max_qty;
            $cart_return_lists[] = $returnItem;
        }

        // Store checkbox state in session
        $checkboxStates = $request->input('delete_check', []);
        foreach ($cart_return_lists as &$item) {
            $item['checked'] = in_array($item['product_id'], $checkboxStates);
        }

        $request->session()->forget('return_purchase_data');
        $request->session()->put('return_purchase_data', $cart_return_lists);

        $purchase_details = $request->session()->get('return_purchase_data');

        if ($purchase_details) {
            $view = view('admin.pages.purchase_return.return-list', compact('purchase_details'))->render();
            return response()->json(['html' => $view]);
        } else {
            return response()->json(['error' => 'No purchase details found.'], 404);
        }
    }


    //update supplier payment
    public function updateSupplierPayment(Request $request)
    {
        $request->validate([
            'purchase_id' => 'required|exists:purchase_id',
            'amount' => 'required|numeric|min:0'
        ]);

        $payment = SupplierPayment::find($request->id);

        if ($payment) {
            $payment->update([
                'amount' => $request->amount
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Payment updated successfully'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Payment not found'
        ]);
    }

    //delete supplier payment
    public function deleteSupplierPayment(Request $request)
    {
        $payment = SupplierPayment::find($request->id);

        if ($payment) {
            $payment->delete();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Payment not found']);
    }

    /* function return_purchase_details_updated(Request $request)
    {
        $product_id = $request->product_id;
        $quantity = $request->return_quantity;
        $purchase_details =  $request->session()->get('return_purchase_data');

        $cart_return_lists = [];
        foreach ($purchase_details as $returnItem) {
			//return $returnItem['product_id'];
            $productPrice = ProductPrice::where('product_id', $returnItem['product_id'])
                ->where('warehouse_id', $returnItem['warehouse_id'])->first();

            if ($productPrice->quantity < $returnItem['quantity']) {
                $max_qty = $productPrice->quantity;
            } else {
                $max_qty = $returnItem['quantity'];
            }

            if ($returnItem['product_id'] == $product_id) {
                $return_total_amount = $quantity * $returnItem['purchase_cost'];
                $cart_return_list = array(
                    "purchase_id" => $returnItem['purchase_id'],

                    "warehouse_id" => $returnItem['warehouse_id'],
                    "supplier_id" => $returnItem['supplier_id'],

                    "product_id" => $returnItem['product_id'],
                    "product_name" => $returnItem['product_name'],
                    "product_sku" => $returnItem['product_sku'],

                    "previous_average_cost" => $returnItem['previous_average_cost'],
                    "purchase_cost" => $returnItem['purchase_cost'],

                    "expire_date" => $returnItem['expire_date'],
                    "purchase_date" => $returnItem['purchase_date'],

                    "max_qty" => $max_qty,
                    "old_qty" => $returnItem['old_qty'],
                    "quantity" =>  $quantity,
                    "total_cost" => $return_total_amount
                );
            } else {
                $cart_return_list = array(
                    "purchase_id" => $returnItem['purchase_id'],

                    "warehouse_id" => $returnItem['warehouse_id'],
                    "supplier_id" => $returnItem['supplier_id'],

                    "product_id" => $returnItem['product_id'],
                    "product_name" => $returnItem['product_name'],
                    "product_sku" => $returnItem['product_sku'],

                    "previous_average_cost" => $returnItem['previous_average_cost'],
                    "purchase_cost" => $returnItem['purchase_cost'],

                    "expire_date" => $returnItem['expire_date'],
                    "purchase_date" => $returnItem['purchase_date'],

                    "max_qty" => $max_qty,
                    "old_qty" => $returnItem['old_qty'],
                    "quantity" => $returnItem['quantity'],
                    "total_cost" => $returnItem['total_cost']
                );
            }
            array_push($cart_return_lists, $cart_return_list);
        }
        // return $cart_return_lists;
        $request->session()->forget('return_purchase_data');
        $request->session()->put('return_purchase_data', $cart_return_lists);
        $purchase_details = $request->session()->get('return_purchase_data');

        if ($purchase_details) {

            $view = view('admin.pages.purchase_return.return-list', compact('purchase_details'))->render();
            return response()->json(['html' => $view]);
        } else {
            return 'Order Not Found!!!';
        }
    }*/

    function return_purchase_details_deleted(Request $request)
    {
        $product_id = $request->product_id;

        $purchase_details =  $request->session()->get('return_purchase_data');

        foreach ($purchase_details as $returnItem) {

            $productPrice = ProductPrice::where('product_id', $returnItem['product_id'])
                ->where('warehouse_id', $returnItem['warehouse_id'])->first();

            if ($productPrice->quantity < $returnItem['quantity']) {
                $max_qty = $productPrice->quantity;
            } else {
                $max_qty = $returnItem['quantity'];
            }

            if ($returnItem['product_id'] == $product_id) {
            } else {
                $cart_return_list = array(
                    "purchase_id" => $returnItem['purchase_id'],

                    "warehouse_id" => $returnItem['warehouse_id'],
                    "supplier_id" => $returnItem['supplier_id'],

                    "product_id" => $returnItem['product_id'],
                    "product_name" => $returnItem['product_name'],
                    "product_sku" => $returnItem['product_sku'],

                    "previous_average_cost" => $returnItem['previous_average_cost'],
                    "purchase_cost" => $returnItem['purchase_cost'],

                    "expire_date" => $returnItem['expire_date'],
                    "purchase_date" => $returnItem['purchase_date'],

                    "max_qty" => $max_qty,
                    "old_qty" => $returnItem['old_qty'],
                    "quantity" => $returnItem['quantity'],
                    "total_cost" => $returnItem['total_cost']
                );
                $cart_return_lists[] = $cart_return_list;
            }
        }
        $request->session()->forget('return_purchase_data');
        $request->session()->put('return_purchase_data', $cart_return_lists);
        $purchase_details = $request->session()->get('return_purchase_data');

        if ($purchase_details) {

            $view = view('admin.pages.purchase_return.return-list', compact('purchase_details'))->render();
            return response()->json(['html' => $view]);
        } else {
            return 'Order Not Found!!!';
        }
    }
    public function purchase_return_modal(Request $request, $id)
    {
        $purchase_return_details = PurchaseReturn::with(['purchase_return_item' => function ($query) {
            $query->with('product');
        }, 'warehouse', 'supplier'])->findOrFail($request->id);
        $view =  view('admin.pages.purchase_return.show-modal', compact('purchase_return_details'))->render();
        return response()->json(['html' => $view]);
    }

    public function purchase_product_return_details(Request $request)
    {

        $product_id = $request->product_id;
        $warehouse_id = $request->warehouse_id;
        $purchase_quantity = $request->sale_quantity;
        $supplier_id = $request->supplier_id;
        $type = $request->type;

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)
            ->where('product_prices.warehouse_id', $warehouse_id)
            ->where('product_prices.quantity', '>', 0)
            ->first();

        if ($product_details) {
            $purchase_warehouse_supplier = $request->session()->get('purchase_warehouse_supplier');
            if (!$purchase_warehouse_supplier) {
                $purchase_warehouse_suppliers = array(

                    "warehouse_id" => $warehouse_id,
                    "supplier_id" => $supplier_id,

                );
                $request->session()->put('purchase_warehouse_supplier', $purchase_warehouse_suppliers);
            }
            $cart_list = $request->session()->get('purchase_product_return_list');
            if (!$cart_list) {

                $cart_purchase_list[] = array(
                    "product_id" => $product_details->product_id,
                    "brand_id" => $product_details->brand_id,
                    "sku" => $product_details->sku,
                    "product_type" => $product_details->product_type,
                    "product_size_id" => $product_details->product_size_id,
                    "product_color_id" => $product_details->product_color_id,
                    "name" => $product_details->name,
                    "product_exp_date" => $product_details->product_exp_date,
                    "ave_cost_price" => $product_details->cost_price,
                    "price" => $product_details->cost_price,
                    "stock_quantity" => $product_details->quantity,
                    "quantity" => 1
                );
                $request->session()->put('purchase_product_return_list', $cart_purchase_list);
            } else {

                $product_has = 0;

                foreach ($cart_list as $key => $value) {

                    if ($value['product_id'] == $product_id) {

                        if ($type == 1) {
                            $purchase_quantity = $value['quantity'] + $purchase_quantity;
                        }

                        $purchase_price = $request->purchase_price;
                        $cart_purchase_list_ar = array(
                            "product_id" => $product_details->product_id,
                            "brand_id" => $product_details->brand_id,
                            "sku" => $product_details->sku,
                            "product_type" => $product_details->product_type,
                            "product_size_id" => $product_details->product_size_id,
                            "product_color_id" => $product_details->product_color_id,
                            "name" => $product_details->name,
                            "product_exp_date" => $product_details->product_exp_date,
                            "ave_cost_price" => $product_details->cost_price,
                            "price" => $purchase_price,
                            "stock_quantity" => $product_details->quantity,
                            "quantity" => $purchase_quantity
                        );
                        $product_has = 1;
                    } else {

                        $cart_purchase_list_ar = array(
                            "product_id" => $value['product_id'],
                            "brand_id" => $value['brand_id'],
                            "sku" => $value['sku'],
                            "product_type" => $value['product_type'],
                            "product_size_id" => $value['product_size_id'],
                            "product_color_id" => $value['product_color_id'],
                            "name" => $value['name'],
                            "product_exp_date" => $value['product_exp_date'],
                            "price" => $value['price'],
                            "ave_cost_price" => $value['ave_cost_price'],
                            "stock_quantity" => $value['stock_quantity'],
                            "quantity" => $value['quantity']
                        );
                    }
                    $cart_purchase_list[] = $cart_purchase_list_ar;
                }

                $request->session()->forget('purchase_product_return_list');

                $request->session()->put('purchase_product_return_list', $cart_purchase_list);

                if ($product_has == 0) {
                    $cart_purchase_list = array(
                        "product_id" => $product_details->product_id,
                        "name" => $product_details->name,
                        "product_exp_date" => $product_details->product_exp_date,
                        "brand_id" => $product_details->brand_id,
                        "sku" => $product_details->sku,
                        "product_type" => $product_details->product_type,
                        "product_size_id" => $product_details->product_size_id,
                        "product_color_id" => $product_details->product_color_id,
                        "ave_cost_price" => $product_details->cost_price,
                        "price" => $product_details->cost_price,
                        "stock_quantity" => $product_details->quantity,
                        "quantity" => 1
                    );
                    $request->session()->push('purchase_product_return_list', $cart_purchase_list);
                }
            }
            //$request->session()->forget('purchase_product_return_list');
            // return $cart_list = $request->session()->get('purchase_product_return_list');

            return response()->json($product_details);
        } else {
            $request->session()->forget('purchase_warehouse_supplier');
            $request->session()->forget('purchase_product_return_list');

            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }
    public function purchase_product_return_session_delete(Request $request)
    {
        $request->session()->forget('purchase_warehouse_supplier');
        $request->session()->forget('purchase_product_return_list');
        return back()->with('info', 'Session destroy successfully!!!');
    }

    public function purchase_return_total_amount_quantity(Request $request)
    {
        $cart_list = $request->session()->get('purchase_product_return_list');
        $data['quantity'] = 0;
        $data['amount'] = 0;
        foreach ($cart_list as $key => $value) {

            $data['quantity'] +=  $value['quantity'];
            $data['amount'] +=  intval($value['quantity']) * intval($value['price']);
        }
        return response()->json($data);
        // return $amount;
    }

    public function purchase_product_return_delete(Request $request)
    {
        $product_id = $request->product_id;
        $cart_list = $request->session()->get('purchase_product_return_list');
        if (!$cart_list) {
            $request->session()->forget('purchase_product_return_list');
            return 0;
        } else {
            $cart_purchase_list_pp = Session::get('purchase_product_return_list');
            foreach ($cart_list as $key => $value) {

                if ($cart_purchase_list_pp[$key]['product_id'] == $product_id) {
                } else {

                    $cart_purchase_list_ar = array(
                        "product_id" => $cart_purchase_list_pp[$key]['product_id'],
                        "brand_id" => $cart_purchase_list_pp[$key]['brand_id'],
                        "sku" => $cart_purchase_list_pp[$key]['sku'],
                        "product_exp_date" => $cart_purchase_list_pp[$key]['product_exp_date'],
                        "product_type" => $cart_purchase_list_pp[$key]['product_type'],
                        "product_size_id" => $cart_purchase_list_pp[$key]['product_size_id'],
                        "product_color_id" => $cart_purchase_list_pp[$key]['product_color_id'],
                        "name" => $cart_purchase_list_pp[$key]['name'],
                        "price" => $cart_purchase_list_pp[$key]['price'],
                        "ave_cost_price" => $cart_purchase_list_pp[$key]['ave_cost_price'],
                        "stock_quantity" => $cart_purchase_list_pp[$key]['stock_quantity'],
                        "quantity" => $cart_purchase_list_pp[$key]['quantity']
                    );
                    $cart_purchase_list[] = $cart_purchase_list_ar;
                }
            }

            $request->session()->forget('purchase_product_return_list');

            $request->session()->put('purchase_product_return_list', $cart_purchase_list);
            return response()->json($cart_purchase_list);
        }
    }

    public function returnProductstore(Request $request)
    {

        $total = $request->sub_total_amount;
        $supplier_id = $request->supplier_id;
        $supplier_id = $request->warehouse_id;

        $products = Session::get('purchase_product_return_list');
        $products;
        $purchase_items = [];
        foreach ($products as $product) {
            $product_item = [
                'product_id' => $product['product_id'],
                'warehouse_id' => intval($request->warehouse_id),
                'supplier_id' => $request->supplier_id,
                'purchase_date' => $request->purchase_date,
                'purchase_cost' => $product['price'],
                'expire_date' => $product['product_exp_date'],
                'previous_average_cost' => $product['ave_cost_price'],
                'quantity' => intval($product['quantity']),
                'quantity_received' => intval($product['quantity']),
                'total_cost' => ($product['price']) * $product['quantity'],
            ];
            array_push($purchase_items, $product_item);
        }

        // if ($request->hasfile('attachment')) {
        //     $attachment = $request->file('attachment');
        //     $folder = 'files';
        //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
        // }

        $product_purchase = [
            'supplier_id' => intval($request->supplier_id),
            'warehouse_id' => intval($request->warehouse_id),
            'biller_id' => Auth::user()->id,

            'purchase_return_date' => $request->purchase_date,
            'reference_no' => $request->reference_no,

            'purchase_return_note' => $request->note,
            'attachment' => 1,
            'payment_term' => $request->payment_term,
            'payment_gateway' => $request->payment_gateway,
            'transaction_id' => $request->transaction_id,
            'status' => $request->status ? $request->status : 1,
            'total_qty' => $request->purchase_total_qty,
            'total_amount' => $request->purchase_total_amount,
            'created_by' => Auth::user()->id,

            // 'product_items' =>$purchase_items

        ];

        foreach ($purchase_items as $item) {
            ProductPrice::where('product_id', $item['product_id'])
                ->where('warehouse_id', $item['warehouse_id'])
                ->decrement('quantity', $item['quantity']);
        }

        $created_purchase = PurchaseReturn::create($product_purchase);
        $created_purchase->purchase_return_item()->createMany($purchase_items);

        $request->session()->forget('purchase_product_return_list');
        $request->session()->forget('purchase_warehouse_supplier');

        return redirect()->route('admin.purchase-return.index')
            ->with('success', 'Purchase Return Successfully!!!');
    }
}
