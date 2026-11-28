<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Transfer;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PDF;

class TransferController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:transfer-list|transfer-create|transfer-edit|transfer-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:transfer-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:transfer-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:transfer-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;

        $transfers_query = Transfer::with([
            'transfer_items',
            'fromWarehouse:id,name',
            'toWarehouse:id,name',
        ]);
        $transfers_query->where('online_transfer', 0);
        if ($request->keyword) {
            $keyword = $request->keyword;
            $searchId = $keyword;

            // Handle TRF-YYYYMMDD-ID format or padded ID (e.g., 009537)
            if (preg_match('/TRF-\d{8}-(\d+)/', $keyword, $matches)) {
                $searchId = (int)$matches[1];
            } elseif (preg_match('/^0+(\d+)/', $keyword, $matches)) {
                $searchId = (int)$matches[1];
            }

            $transfers_query->where(function ($q) use ($keyword, $searchId) {
                $q->where('id', 'LIKE', "%" . $searchId . '%')
                    ->orWhere('reference_no', 'LIKE', "%" . $keyword . '%');
            });
        }
        if ($request->warehouse_id) {
            $transfers_query->where('warehouse_id',  $request->warehouse_id);
        }
        if ($request->to_warehouse_id) {
            $transfers_query->where('to_warehouse_id',  $request->to_warehouse_id);
        }
        if ($request->start_date) {
            $transfers_query->where('date', '>=', $request->start_date);
        }
        if ($request->start_date) {
            $transfers_query->where('date', '<=', $request->end_date);
        }

        $transfers = $transfers_query->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        $report_total_query = Transfer::query()
            ->join('transfer_items', 'transfers.id', '=', 'transfer_items.transfer_id')
            ->selectRaw('SUM(transfer_items.unit_quantity) as total_quantity')
            ->with('transfer_items')->where('online_transfer', 0);

        if ($request->keyword) {
            $report_total_query->where('transfers.id', 'LIKE', "%" . $request->keyword . '%');
        }
        if ($request->warehouse_id) {
            $report_total_query->where('transfers.warehouse_id', $request->warehouse_id);
        }
        if ($request->to_warehouse_id) {
            $report_total_query->where('transfers.to_warehouse_id', $request->to_warehouse_id);
        }
        if ($request->start_date) {
            $report_total_query->where('transfers.date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $report_total_query->where('transfers.date', '<=', $request->end_date);
        }

        $report_total_quantity = $report_total_query->value('total_quantity') ?? 0;

        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();


        return view('admin.pages.transfers.latest-index', compact('transfers', 'per_page', 'report_total_quantity', 'warehouses'));
    }

    public function create(Request $request)
    {
        $request->session()->forget('session_transfer_list');
        $request->session()->forget('from_warehouse_id');
        $request->session()->forget('to_warehouse_id');

        $billers = Auth::user();
        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();
        return view('admin.pages.transfers.add', compact('warehouses', 'billers'));
    }


    public function store(Request $request)
    {
        try {
            DB::transaction(function () use ($request) {
                $products = Session::get('session_transfer_list');
                $transfer_items = [];

                if (is_array($products) || is_object($products)) {
                    foreach ($products as $product) {
                        $transfer_items[] = [
                            'product_id'       => $product['product_id'],
                            'warehouse_id'     => intval($product['warehouse_id']),
                            'to_warehouse_id'  => intval($request->to_warehouse_id),
                            'unit_quantity'    => $product['unit_quantity'],
                        ];
                    }
                } else {
                    throw new \Exception("Invalid product list in session");
                }

                $product_transfer = [
                    'created_by'      => Auth::id(),
                    'warehouse_id'    => $request->warehouse_id,
                    'to_warehouse_id' => $request->to_warehouse_id,
                    'reference_no'    => $request->reference_no,
                    'quantity'        => $request->total_transfer_quantity,
                    'transfer_status' => $request->transfer_status,
                    'date'            => $request->order_date,
                    'note'            => $request->note,
                ];

                // If transfer status is "completed"
                if ($request->transfer_status == '2') {
                    foreach ($transfer_items as $item) {

                        // Check stock availability

                        $this->currentStockCheck(
                            $item['product_id'],
                            $item['warehouse_id'],
                            $item['unit_quantity']
                        );

                        // Deduct from source warehouse
                        ProductPrice::where('product_id', $item['product_id'])
                            ->where('warehouse_id', $item['warehouse_id'])
                            ->decrement('quantity', $item['unit_quantity']);

                        // Add to destination warehouse
                        ProductPrice::where('product_id', $item['product_id'])
                            ->where('warehouse_id', $item['to_warehouse_id'])
                            ->increment('quantity', $item['unit_quantity']);

                        // Notify reseller
                        $this->resellerNotificationSend(
                            $item['product_id'],
                            $item['warehouse_id'],
                            'transfer',
                        );
                    }
                }

                // Create transfer & items
                $created_purchase = Transfer::create($product_transfer);
                $created_purchase->transfer_items()->createMany($transfer_items);

                // Clear session data
                $request->session()->forget('session_transfer_list');
                $request->session()->forget('from_warehouse_id');
                $request->session()->forget('to_warehouse_id');
            });

            // Only executed if transaction succeeds
            return redirect()
                ->route('admin.transfer.index')
                ->with('success', 'Transfer Added Successfully!!!');

        } catch (\Throwable $e) {

            return back()
                ->withInput()
                ->with('error', 'Transfer failed: ' . $e->getMessage());
        }
    }


    public function show($id)
    {
        $transfer_details = Transfer::with([
            'transfer_items' => function ($query) {
                $query->with('product');
            },
            'warehouse',
            'toWarehouse',
            'biller',
            'updateuser',
            'forwardBy',
            'receivedBy'
        ])->findOrFail($id);

        return view('admin.pages.transfers.transfer_details', compact('transfer_details'));
    }


    public function edit(Request $request, $id)
    {
        $request->session()->forget('update_session_transfer_list');
        $request->session()->forget('update_transfer_from_warehouse_id');
        $request->session()->forget('update_transfer_to_warehouse_id');

        $transfer_details = Transfer::with(['transfer_items' => function ($query) {
            $query->with('product');
        }, 'warehouse', 'toWarehouse'])->findOrFail($id);

        $from_warehouse_id = $request->session()->get('update_transfer_from_warehouse_id');

        if (!$from_warehouse_id) {
            $from_warehouse_ids = array(
                "warehouse_id" => $transfer_details->warehouse_id,
            );
            $request->session()->put('update_transfer_from_warehouse_id', $from_warehouse_ids);
        }

        $to_warehouse = $request->session()->get('update_transfer_to_warehouse_id');
        if (!$to_warehouse) {
            $to_warehouse_ids = array(
                "warehouse_id" => $transfer_details->to_warehouse_id,
            );
            $request->session()->put('update_transfer_to_warehouse_id', $to_warehouse_ids);
        }

        foreach ($transfer_details->transfer_items as $item) {

            $product_price = ProductPrice::where('product_id', $item->product_id)
                ->where('warehouse_id',  $item->warehouse_id)
                ->first();

            // return $product;
            $transfer_items[] = array(
                "product_id" => $item->product_id,
                "name" => $item->product->name,
                "sku" => $item->product->sku,
                "warehouse_id" => $item->warehouse_id,
                "product_quantity" => $product_price->quantity,
                "unit_quantity" => $item->unit_quantity,
            );
            // array_push($cart_transfer_list, $transfer_items);
            $request->session()->put('update_session_transfer_list', $transfer_items);
        }
        return view('admin.pages.transfers.edit', compact('transfer_details'));
    }


    public function update(Request $request, $id)
    {
        //dd($request->all());
        $session_data = Session::get('update_session_transfer_list');

        //    return $session_data;
        $transfer_items = [];

        if (is_array($session_data) || is_object($session_data)) {

            foreach ($session_data as $item) {
                $product_item = [
                    'product_id' => $item['product_id'],
                    'warehouse_id' => $request->warehouse_id,
                    'to_warehouse_id' => $request->to_warehouse_id,
                    'unit_quantity' => $item['unit_quantity'],

                ];
                array_push($transfer_items, $product_item);
            }
        } else // If $myList was not an array, then this block is executed.
        {
            echo "Unfortunately, an error occured.";
        }

        $product_transfer = [
            'created_by' => Auth::user()->id,
            'warehouse_id' => $request->warehouse_id,
            'to_warehouse_id' => $request->to_warehouse_id,
            'reference_no' => $request->reference_no,
            'quantity' => $request->total_transfer_quantity,
            'transfer_status' => $request->transfer_status,
            'date' => $request->order_date,
            'note' => $request->note,
        ];

        $transfer = Transfer::with('transfer_items')->find($id);
        if ($transfer->transfer_status == '2') {
            foreach ($transfer->transfer_items as $item) {
                // return  $item['to_warehouse_id'];
                $this->currentStockCheck(
                    $item->product_id,
                    $item->warehouse_id,
                    $item->unit_quantity
                );

                ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->warehouse_id)
                    ->increment('quantity', $item->unit_quantity);

                ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->to_warehouse_id)
                    ->decrement('quantity', $item->unit_quantity);

                $this->resellerNotificationSend(
                    $item->product_id,
                    $item->warehouse_id,
                    'transfer',
                );
            }
        }

        //dd($transfer, $transfer_items);
        if ($request->transfer_status == '2') {
            foreach ($transfer_items as $item) {
                $this->currentStockCheck(
                    $item['product_id'],
                    $item['warehouse_id'],
                    $item['unit_quantity']
                );

                ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->decrement('quantity', $item['unit_quantity']);

                ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['to_warehouse_id'])
                    ->increment('quantity', $item['unit_quantity']);

                $this->resellerNotificationSend(
                    $item['product_id'],
                    $item['to_warehouse_id'],
                    'transfer',
                );
            }
        }


        if ($request->transfer_status == '1') {
            foreach ($transfer_items as $item){
               //$item['product_id'], $item['warehouse_id'], $item['unit_quantity']);
                $this->currentStockCheck(
                    $item['product_id'],
                    $item['warehouse_id'],
                    $item['unit_quantity']
                );
            }
        }

        $created_purchase = Transfer::findOrFail($id);
        $created_purchase->transfer_items()->forcedelete();
        $created_purchase->update($product_transfer);
        $created_purchase->transfer_items()->createMany($transfer_items);

        $request->session()->forget('update_session_transfer_list');
        $request->session()->forget('update_transfer_from_warehouse_id');
        $request->session()->forget('update_transfer_to_warehouse_id');

        return redirect()->route('admin.transfer.index')->with('success', 'Transfer Updates Successfully!!!');
    }

    public function destroy($id)
    {
        $transfer = Transfer::with('transfer_items')->findOrFail($id);
        if ($transfer->transfer_status == '2') {
            foreach ($transfer->transfer_items as $item) {
                // return  $item->to_warehouse_id;
                ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->warehouse_id)
                    ->increment('quantity', $item->unit_quantity);

                ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->to_warehouse_id)
                    ->decrement('quantity', $item->unit_quantity);
            }
        }

        Transfer::destroy($id);
        return redirect()->route('admin.transfer.index')->with('error', 'Transfer Deleted successfully!');
    }


	public function changeStatus($id)
	{
		try {
			DB::transaction(function () use ($id) {
				$transfer = Transfer::with('transfer_items')->lockForUpdate()->findOrFail($id);

				if ($transfer->transfer_status == 2) {
					// Revert the transfer
					foreach ($transfer->transfer_items as $item) {
						$fromStock = ProductPrice::where('product_id', $item->product_id)
							->where('warehouse_id', $item->warehouse_id)
							->lockForUpdate()
							->firstOrCreate(['product_id' => $item->product_id, 'warehouse_id' => $item->warehouse_id], ['quantity' => 0]);

						$toStock = ProductPrice::where('product_id', $item->product_id)
							->where('warehouse_id', $item->to_warehouse_id)
							->lockForUpdate()
							->firstOrCreate(['product_id' => $item->product_id, 'warehouse_id' => $item->to_warehouse_id], ['quantity' => 0]);

						$fromStock->increment('quantity', $item->unit_quantity);
						$toStock->decrement('quantity', $item->unit_quantity);

						$this->resellerNotificationSend($item->product_id, $item->warehouse_id, 'return_transfer');

						Log::channel('transfer')->info("Reverted transfer ID {$transfer->id} | Product {$item->product_id} | From WH {$item->warehouse_id} (+{$item->unit_quantity}) | To WH {$item->to_warehouse_id} (-{$item->unit_quantity})");
					}

					$transfer->update(['transfer_status' => 1]);
				}

				elseif ($transfer->transfer_status == 1) {
					// Apply the transfer
					foreach ($transfer->transfer_items as $item) {
						$fromStock = ProductPrice::where('product_id', $item->product_id)
							->where('warehouse_id', $item->warehouse_id)
							->lockForUpdate()
							->firstOrCreate(['product_id' => $item->product_id, 'warehouse_id' => $item->warehouse_id], ['quantity' => 0]);

						$toStock = ProductPrice::where('product_id', $item->product_id)
							->where('warehouse_id', $item->to_warehouse_id)
							->lockForUpdate()
							->firstOrCreate(['product_id' => $item->product_id, 'warehouse_id' => $item->to_warehouse_id], ['quantity' => 0]);

						$prevQty = $fromStock->quantity;

						$this->currentStockCheck($item->product_id, $item->warehouse_id, $item->unit_quantity);

						$fromStock->decrement('quantity', $item->unit_quantity);
						$toStock->increment('quantity', $item->unit_quantity);

						$this->resellerNotificationSend($item->product_id, $item->warehouse_id, 'transfer', $prevQty);

						Log::channel('transfer')->info("Applied transfer ID {$transfer->id} | Product {$item->product_id} | From WH {$item->warehouse_id} (-{$item->unit_quantity}) | To WH {$item->to_warehouse_id} (+{$item->unit_quantity}) | PrevQty: {$prevQty}");
					}

					$transfer->update(['transfer_status' => 2]);
				}
			});

			return redirect()
				->route('admin.transfer.index')
				->with('success', 'Transfer Status changed successfully!');

		} catch (\Throwable $e) {
			Log::channel('transfer')->error("Transfer change failed: " . $e->getMessage());

			return back()->with('error', 'Status change failed: ' . $e->getMessage());
		}
	}


    public function transfer_details(Request $request)
    {
        $product_id = $request->product_id;
        $warehouse_id = $request->warehouse_id;
        $to_warehouse_id = $request->to_warehouse_id;
        $unit_quantity = $request->unit_quantity;
        $type = $request->type;

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)
            ->where('product_prices.warehouse_id', $warehouse_id)
            ->where('product_prices.quantity', '>', 0)
            ->first();

        if ($product_details) {
            $from_warehouse_id = $request->session()->get('from_warehouse_id');

            if (!$from_warehouse_id) {
                $from_warehouse_ids = array(
                    "warehouse_id" => $warehouse_id,
                );
                $request->session()->put('from_warehouse_id', $from_warehouse_ids);
            }

            $to_warehouse = $request->session()->get('to_warehouse_id');
            if (!$to_warehouse) {
                $to_warehouse_ids = array(
                    "warehouse_id" => $to_warehouse_id,
                );
                $request->session()->put('to_warehouse_id', $to_warehouse_ids);
            }

            $transfer_list = $request->session()->get('session_transfer_list');
            if (!$transfer_list) {

                $session_transfer_list[] = array(
                    "product_id" => $product_details->product_id,
                    "name" => $product_details->name,
                    "sku" => $product_details->sku,
                    "warehouse_id" => $product_details->warehouse_id,
                    "product_quantity" => $product_details->quantity,
                    "unit_quantity" => $unit_quantity,
                );
                $request->session()->put('session_transfer_list', $session_transfer_list);
            } else {

                $product_has = 0;
                $session_transfer_list_pp = Session::get('session_transfer_list');
                foreach ($transfer_list as $key => $value) {

                    if ($session_transfer_list_pp[$key]['product_id'] == $product_id && $session_transfer_list_pp[$key]['warehouse_id'] == $warehouse_id) {

                        if ($type == 1) {
                            $unit_quantity = $value['unit_quantity'] + $unit_quantity;
                        }

                        $session_transfer_list_ar = array(
                            "product_id" => $product_details->product_id,
                            "name" => $product_details->name,
                            "sku" => $product_details->sku,
                            "warehouse_id" => $product_details->warehouse_id,
                            "product_quantity" => $product_details->quantity,
                            "unit_quantity" => $unit_quantity,
                        );

                        $product_has = 1;
                    } else {

                        $session_transfer_list_ar = array(
                            "product_id" => $session_transfer_list_pp[$key]['product_id'],
                            "name" => $session_transfer_list_pp[$key]['name'],
                            "sku" => $session_transfer_list_pp[$key]['sku'],
                            "warehouse_id" => $session_transfer_list_pp[$key]['warehouse_id'],
                            "product_quantity" => $session_transfer_list_pp[$key]['product_quantity'],
                            "unit_quantity" => $session_transfer_list_pp[$key]['unit_quantity'],
                        );
                    }
                    $session_transfer_list[] = $session_transfer_list_ar;
                }

                $request->session()->forget('session_transfer_list');

                $request->session()->put('session_transfer_list', $session_transfer_list);

                if ($product_has == 0) {
                    $session_transfer_list = array(
                        "product_id" => $product_details->product_id,
                        "name" => $product_details->name,
                        "sku" => $product_details->sku,
                        "warehouse_id" => $product_details->warehouse_id,
                        "product_quantity" => $product_details->product_quantity,
                        "unit_quantity" => $unit_quantity,

                    );
                    $request->session()->push('session_transfer_list', $session_transfer_list);
                }
            }
            //$request->session()->forget('session_transfer_list');
            // return $session_transfer_list;

            return response()->json($product_details);
        } else {
            // $request->session()->forget('from_warehouse_id');
            // $request->session()->forget('to_warehouse_id');
            // $request->session()->forget('session_transfer_list');

            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }
    public function transfer_session_forget(Request $request)
    {
        $request->session()->forget('from_warehouse_id');
        $request->session()->forget('to_warehouse_id');
        $request->session()->forget('session_transfer_list');
        return back()->with('info', 'Session Destroy Successfully!');
    }
    public function update_transfer_details(Request $request)
    {
        $product_id = $request->product_id;
        $warehouse_id = $request->warehouse_id;
        $to_warehouse_id = $request->to_warehouse_id;
        $unit_quantity = $request->unit_quantity;
        $type = $request->type;

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)
            ->where('product_prices.warehouse_id', $warehouse_id)
            ->where('product_prices.quantity', '>', 0)
            ->first();

        if ($product_details) {
            $from_warehouse_id = $request->session()->get('update_transfer_from_warehouse_id');

            if (!$from_warehouse_id) {
                $from_warehouse_ids = array(
                    "warehouse_id" => $warehouse_id,
                );
                $request->session()->put('update_transfer_from_warehouse_id', $from_warehouse_ids);
            }

            $to_warehouse = $request->session()->get('update_transfer_to_warehouse_id');
            if (!$to_warehouse) {
                $to_warehouse_ids = array(
                    "warehouse_id" => $to_warehouse_id,
                );
                $request->session()->put('update_transfer_to_warehouse_id', $to_warehouse_ids);
            }

            $transfer_list = $request->session()->get('update_session_transfer_list');
            if (!$transfer_list) {

                $update_session_transfer_list[] = array(
                    "product_id" => $product_details->product_id,
                    "name" => $product_details->name,
                    "sku" => $product_details->sku,
                    "warehouse_id" => $product_details->warehouse_id,
                    "product_quantity" => $product_details->quantity,
                    "unit_quantity" => $unit_quantity,
                );
                $request->session()->put('update_session_transfer_list', $update_session_transfer_list);
            } else {

                $product_has = 0;
                $update_session_transfer_list_pp = Session::get('update_session_transfer_list');
                foreach ($transfer_list as $key => $value) {

                    if ($update_session_transfer_list_pp[$key]['product_id'] == $product_id && $update_session_transfer_list_pp[$key]['warehouse_id'] == $warehouse_id) {

                        if ($type == 1) {
                            $unit_quantity = $value['unit_quantity'] + $unit_quantity;
                        }

                        $update_session_transfer_list_ar = array(
                            "product_id" => $product_details->product_id,
                            "name" => $product_details->name,
                            "sku" => $product_details->sku,
                            "warehouse_id" => $product_details->warehouse_id,
                            "product_quantity" => $product_details->quantity,
                            "unit_quantity" => $unit_quantity,
                        );

                        $product_has = 1;
                    } else {

                        $update_session_transfer_list_ar = array(
                            "product_id" => $update_session_transfer_list_pp[$key]['product_id'],
                            "name" => $update_session_transfer_list_pp[$key]['name'],
                            "sku" => $update_session_transfer_list_pp[$key]['sku'],
                            "warehouse_id" => $update_session_transfer_list_pp[$key]['warehouse_id'],
                            "product_quantity" => $update_session_transfer_list_pp[$key]['product_quantity'],
                            "unit_quantity" => $update_session_transfer_list_pp[$key]['unit_quantity'],
                        );
                    }
                    $update_session_transfer_list[] = $update_session_transfer_list_ar;
                }

                $request->session()->forget('update_session_transfer_list');

                $request->session()->put('update_session_transfer_list', $update_session_transfer_list);

                if ($product_has == 0) {
                    $update_session_transfer_list = array(
                        "product_id" => $product_details->product_id,
                        "name" => $product_details->name,
                        "sku" => $product_details->sku,
                        "warehouse_id" => $product_details->warehouse_id,
                        "product_quantity" => $product_details->product_quantity,
                        "unit_quantity" => $unit_quantity,

                    );
                    $request->session()->push('update_session_transfer_list', $update_session_transfer_list);
                }
            }
            //$request->session()->forget('update_session_transfer_list');
            // return $update_session_transfer_list;

            return response()->json($product_details);
        } else {
            // $request->session()->forget('update_transfer_from_warehouse_id');
            // $request->session()->forget('update_transfer_to_warehouse_id');
            // $request->session()->forget('update_session_transfer_list');

            $msg = ['msg' => "Quantity not found!", 'data' => 0];
            return response()->json($msg);
        }
    }

    public function update_transfer_session_forget(Request $request)
    {
        $request->session()->forget('update_transfer_from_warehouse_id');
        $request->session()->forget('update_transfer_to_warehouse_id');
        $request->session()->forget('update_session_transfer_list');
        return back()->with('info', 'Session Reset Successfully!');
    }
    public function transfer_towarehouse(Request $request)
    {
        // return $request->warehouse_id;
        $data['warehouse']  = Warehouse::where('id', '!=', $request->warehouse_id)->where('status', 1)->get();
        return response()->json($data);
    }

    public function get_total_quantity(Request $request)
    {
        $cart_list = $request->session()->get('session_transfer_list');
        $data['total_quantity'] = 0;
        foreach ($cart_list as $key => $value) {

            $data['total_quantity'] +=  $value['unit_quantity'];
        }
        return response()->json($data);
        // return $amount;
    }
    public function update_get_total_quantity(Request $request)
    {
        $cart_list = $request->session()->get('update_session_transfer_list');
        $data['total_quantity'] = 0;
        foreach ($cart_list as $key => $value) {

            $data['total_quantity'] +=  $value['unit_quantity'];
        }
        return response()->json($data);
        // return $amount;
    }

    public function transfer_cart_product_delete(Request $request)
    {
        $product_id = $request->product_id;
        $cart_list = $request->session()->get('session_transfer_list');
        if (!$cart_list) {
            $request->session()->forget('session_transfer_list');
            return 0;
        } else {
            $session_transfer_list_pp = Session::get('session_transfer_list');
            foreach ($cart_list as $key => $value) {

                if ($session_transfer_list_pp[$key]['product_id'] == $product_id) {
                } else {

                    $session_transfer_list_ar = array(
                        "product_id" => $session_transfer_list_pp[$key]['product_id'],
                        "name" => $session_transfer_list_pp[$key]['name'],
                        "sku" => $session_transfer_list_pp[$key]['sku'],
                        "warehouse_id" => $session_transfer_list_pp[$key]['warehouse_id'],
                        "product_quantity" => $session_transfer_list_pp[$key]['product_quantity'],
                        "unit_quantity" => $session_transfer_list_pp[$key]['unit_quantity'],
                    );
                    $session_transfer_list[] = $session_transfer_list_ar;
                }
            }

            $request->session()->forget('session_transfer_list');

            $request->session()->put('session_transfer_list', $session_transfer_list);
            return response()->json($session_transfer_list);
        }
    }
    public function update_transfer_cart_product_delete(Request $request)
	{
		$product_id = $request->product_id;
		$cart_list = $request->session()->get('update_session_transfer_list');

		if (!$cart_list) {
			$request->session()->forget('update_session_transfer_list');
			return 0;
		} else {
			$update_session_transfer_list_pp = Session::get('update_session_transfer_list');

			// ✅ Initialize the array before using it
			$update_session_transfer_list = [];

			foreach ($cart_list as $key => $value) {
				if ($update_session_transfer_list_pp[$key]['product_id'] != $product_id) {
					$update_session_transfer_list[] = [
						"product_id"       => $update_session_transfer_list_pp[$key]['product_id'],
						"name"             => $update_session_transfer_list_pp[$key]['name'],
						"sku"              => $update_session_transfer_list_pp[$key]['sku'],
						"warehouse_id"     => $update_session_transfer_list_pp[$key]['warehouse_id'],
						"product_quantity" => $update_session_transfer_list_pp[$key]['product_quantity'],
						"unit_quantity"    => $update_session_transfer_list_pp[$key]['unit_quantity'],
					];
				}
			}

			// Reset and update the session values
			$request->session()->forget('update_session_transfer_list');
			$request->session()->forget('update_transfer_from_warehouse_id');
			$request->session()->forget('update_transfer_to_warehouse_id');

			$request->session()->put('update_session_transfer_list', $update_session_transfer_list);

			return response()->json($update_session_transfer_list);
		}
	}

    public function transfer_modal(Request $request, $id)
    {
        $result = Transfer::with([
            'transfer_items' => function ($query) {
                $query->with('product');
            },
            'warehouse',
            'toWarehouse',
            'biller',
            'biller2',
            'forwardBy',
            'receivedBy',
            'adjustmentRequestBy',
            'adjustmentCompletedBy',
            'stockMismatches.product'
        ])->findOrFail($request->id);

        $view = view('admin.pages.transfers.transfer_modal', compact('result'))->render();
        return response()->json(['html' => $view]);
    }

	public function generatePDF($id)
	{
		$transfer_details = Transfer::with(['transfer_items' => function ($query) {
			$query->with('product');
		}, 'warehouse', 'toWarehouse', 'biller'])->findOrFail($id);

		//return $transfer_details;

		$pdf = PDF::loadView('admin.pages.transfers.myPDF', ['transfer_details' => $transfer_details]);

		return $pdf->download('Transfer-' . $transfer_details->date . '-' . $transfer_details->id . '.pdf');
	}

    private function currentStockCheck($product_id, $warehouse_id, $unit_quantity)
    {
        $current_stock_quantity = ProductPrice::where('product_id', $product_id)
            ->where('warehouse_id', $warehouse_id)->value('quantity');

        if (!($current_stock_quantity >= $unit_quantity)) {
            abort(redirect()->back()->with('warning', 'Product stock is not available'));
        }
    }

    private function resellerNotificationSend($product_id, $warehouse_id, $type, $prev_qty = null)
    {
        $product = Product::find($product_id);
        $product_price = ProductPrice::where('product_id', $product_id)
                        ->where('warehouse_id', $warehouse_id)->first();

        $data = [
            "product_id" => $product->id ?? '',
            "sku" => $product->sku ?? '',
            "supplier" => 'AzanWholeSale',
            "name" => $product->name ?? '',
            "price" => $product_price->price_2 ?? '',
            "wholesale_price" => $product->wholesale_price ?? '',
            "stock" => $product_price->quantity ?? '',
        ];
    }
}
