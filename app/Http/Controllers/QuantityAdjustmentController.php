<?php

namespace App\Http\Controllers;

use App\Models\AdjustmentOtp;
use App\Services\Adjustment\AdjustmentCartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\QuantityAdjustment;
use App\Models\Warehouse;
use Illuminate\Support\Str;
use Carbon\Carbon;

class QuantityAdjustmentController extends Controller
{
    function __construct()
    {
        // middleware for quantity adjustments
        $this->middleware('permission:quantity_adjustments-list|quantity_adjustments-create|quantity_adjustments-edit|quantity_adjustments-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:quantity_adjustments-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:quantity_adjustments-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:quantity_adjustments-delete', ['only' => ['destroy']]);

        // middleware for otp adjustments
        $this->middleware('permission:otp-adjustments-list|otp-adjustments-create|otp-adjustments-edit|otp-adjustments-delete', ['only' => ['adjustment_otp']]);
        $this->middleware('permission:otp-adjustments-create', ['only' => ['create_adjustment_otp']]);
        $this->middleware('permission:otp-adjustments-edit', ['only' => ['edit_adjustment_otp']]);
        $this->middleware('permission:otp-adjustments-delete', ['only' => ['destroy_adjustment_otp']]);
    }
    public function index()
    {
        $per_page = request()->par_page ?? 100;
        $quantity_adjustments = QuantityAdjustment::orderBy('id', 'DESC')->paginate($per_page)
            ->withQueryString();
        return view('admin.pages.product.quantity-adjustments', compact('quantity_adjustments'));
    }

    public function create()
    {
        return response()->make(
            'Old Route, please use new route: 
        <a href="' . route('admin.quantity-adjustments.create') . '">
            Go to new route
        </a>',
            410
        );
        $warehouses = Warehouse::orderBy('name', 'ASC')->get();

        return view('admin.pages.product.add-adjustment', compact('warehouses'));
    }

    public function store(Request $request)
    {
        if (Session::has('cart_adjustment_list')) {
            $adjustments = Session::get('cart_adjustment_list');
            $adjustment_items = [];
            foreach ($adjustments as $item) {
                if ($item['action_type'] == 'addition' && intval($item['changble_quantity']) < 1) {
                    return redirect()->back()->with('error', 'For Addition type, minimum quantity must be 1 for product: ' . $item['name']);
                }
                $adjustment_item = [
                    'product_id' => $item['product_id'],
                    'warehouse_id' => $request->warehouse_id,
                    'type' => $item['action_type'],
                    'quantity' => intval($item['changble_quantity']),
                    'product_quantity' => intval($item['quantity']),
                    'status' => 1,
                ];
                array_push($adjustment_items, $adjustment_item);
            }

            $adjustment = [
                'warehouse_id' => $request->warehouse_id,
                'reference_no' => $request->reference_no,
                'note' => $request->note,
                'attachment' => 1,
                'status' => 1,
                'date' => $request->date,
                'otp' => $request->otp,
                'created_by' => Auth::user()->id,
            ];
            $created_adjustment = QuantityAdjustment::create($adjustment);
            $created_adjustment->adjustment_items()->createMany($adjustment_items);

            foreach ($adjustment_items as $item) {
                if ($item['type'] == 'subtraction') {
                    ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->decrement('quantity', $item['quantity']);
                } else {
                    ProductPrice::where('product_id', $item['product_id'])
                        ->where('warehouse_id', $item['warehouse_id'])
                        ->increment('quantity', $item['quantity']);
                }
            }

            $request->session()->forget('cart_adjustment_list');
            $request->session()->forget('adjustment_warehouse');

            return redirect()->route('admin.quantity_adjustments.index')
                ->with('success', 'Adjustment Insert Successfully!!!');
        } else {
            $request->session()->forget('cart_adjustment_list');
            $request->session()->forget('adjustment_warehouse');

            return redirect()->back()->with('error', 'Plese add minimum one items !!!');
        }
    }

    public function show(Request $request, $id)
    {
        $result = QuantityAdjustment::with([
            'warehouse',
            'adjustment_items' => function ($query) {
                $query->with(['product']);
            }
        ])->findOrFail($request->id);



        $view = view('admin.pages.product.quantity-adjustment-details', compact('result'))->render();
        return response()->json(['html' => $view]);
    }


    public function edit(Request $request, $id)
    {
        $quantity_adjustment = QuantityAdjustment::with([
            'warehouse',
            'adjustment_items' => function ($query) {
                $query->with('product');
            }
        ])->findOrFail($id);

        if (Session::has('update_adjustment_list')) {
            $request->session()->forget('update_adjustment_list');
        }


        foreach ($quantity_adjustment->adjustment_items as $item) {
            $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
                ->where('products.id', $item->product_id)
                ->where('product_prices.warehouse_id', $item->warehouse_id)
                ->first();

            $update_adjustment_list[] = array(
                "sku" => $product_details->sku,
                "name" => $product_details->name,
                "quantity_adjustment_id" => $item->quantity_adjustment_id,
                "product_id" => $item->product_id,
                "warehouse_id" => $item->warehouse_id,
                "quantity" => $product_details->quantity,
                "action_type" => $item->type,
                "changble_quantity" => $item->quantity,
            );

            $request->session()->put('update_adjustment_list', $update_adjustment_list);
        }
        // return session()->get('update_adjustment_list');

        return view('admin.pages.product.edit-adjustment', compact('quantity_adjustment'));
    }

    public function update(Request $request, $id)
    {
        $adjustments = Session::get('update_adjustment_list');
        // return $adjustments;
        $adjustment_items = [];
        foreach ($adjustments as $item) {
            $adjustment_item = [
                'product_id' => $item['product_id'],
                'warehouse_id' => $request->warehouse_id,
                'type' => $item['action_type'],
                'quantity' => intval($item['changble_quantity']),
                'product_quantity' => intval($item['quantity']),
                'status' => 1,
            ];
            array_push($adjustment_items, $adjustment_item);
        }

        // if ($request->hasfile('attachment')) {
        //     $attachment = $request->file('attachment');
        //     $folder = 'files';
        //     $data['attachment'] = $this->uploadLocal($attachment, null, $folder);
        // }

        $adjustment = [
            'warehouse_id' => $request->warehouse_id,
            'reference_no' => $request->reference_no,
            'note' => $request->note,
            'attachment' => 1,
            'status' => 1,
            'date' => $request->date,
            'created_by' => Auth::user()->id,
            // 'adjustment_items' =>$adjustment_items

        ];
        $adjustmentModel = QuantityAdjustment::with('adjustment_items')->findOrFail($id);

        // this method for return back Product Price model quantity
        $old_values = $adjustmentModel->adjustment_items;
        foreach ($old_values as $item) {
            if ($item->type == 'subtraction') {
                ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->warehouse_id)
                    ->increment('quantity', $item->quantity);
            }
            if ($item->type == 'addition') {
                ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->warehouse_id)
                    ->decrement('quantity', $item->quantity);
            }
        }
        // return  $item->product_id;

        $adjustmentModel->update($adjustment);
        $adjustmentModel->adjustment_items()->forcedelete();
        $adjustmentModel->adjustment_items()->createMany($adjustment_items);

        foreach ($adjustment_items as $item) {
            // return  $item['product_id'];
            if ($item['type'] == 'subtraction') {
                ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->decrement('quantity', $item['quantity']);
            } else {
                ProductPrice::where('product_id', $item['product_id'])
                    ->where('warehouse_id', $item['warehouse_id'])
                    ->increment('quantity', $item['quantity']);
            }
        }

        $request->session()->forget('update_adjustment_list');
        // $request->session()->forget('adjustment_warehouse');


        return redirect()->route('admin.quantity_adjustments.index')->with('success', 'Adjustment Update Successfully!!!');
    }

    public function destroy($id)
    {

        // this method for return back Product Price model quantity
        $old_values = QuantityAdjustment::with('adjustment_items')->findOrFail($id);
        foreach ($old_values->adjustment_items as $item) {
            if ($item->type == 'subtraction') {
                ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->warehouse_id)
                    ->increment('quantity', $item->quantity);
            }
            if ($item->type == 'addition') {
                ProductPrice::where('product_id', $item->product_id)
                    ->where('warehouse_id', $item->warehouse_id)
                    ->decrement('quantity', $item->quantity);
            }
        }

        QuantityAdjustment::destroy($id);

        return redirect()->back()->with('error', 'Quantity Adjustment Deleted successfully!');
    }

    public function adjustment_details(Request $request)
    {
        $product_id = $request->product_id;
        $warehouse_id = $request->warehouse_id;
        $changble_quantity = $request->changble_quantity ? $request->changble_quantity : 1;
        $action_type = $request->action_type ? $request->action_type : 'addition';

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)
            ->where('product_prices.warehouse_id', $warehouse_id)
            ->first();

        if ($product_details) {
            /** @var AdjustmentCartService $cartService */
            $cartService = app(AdjustmentCartService::class);

            $cartItems = $cartService->getCartItems();
            $existingItem = collect($cartItems)->firstWhere('product_id', $product_details->product_id);

            if ($existingItem) {
                $cartService->updateCartItem($product_details->product_id, $action_type, $request->changble_quantity ?? $existingItem['changble_quantity']);
            } else {
                $cartService->addToCart(
                    [
                        'product_id' => $product_details->product_id,
                        'sku'        => $product_details->sku,
                        'name'       => $product_details->name,
                        'quantity'   => $product_details->quantity,
                    ],
                    $warehouse_id,
                    $action_type,
                    $changble_quantity
                );
            }

            return response()->json($product_details);
        } else {
            /** @var AdjustmentCartService $cartService */
            $cartService = app(AdjustmentCartService::class);
            $cartService->clearCart();

            return redirect()->route('admin.quantity-adjustments.create')
                ->with('info', 'Adjustment Reset Successfully!');
        }
    }

    public function adjustment_details_session_forget(Request $request)
    {
        /** @var AdjustmentCartService $cartService */
        $cartService = app(AdjustmentCartService::class);
        $cartService->clearCart();

        return redirect()->route('admin.quantity-adjustments.create')
            ->with('info', 'Adjustment Reset Successfully!');
    }

    // public function count_adjustment_quantity(Request $request)
    // {
    //     $cart_list = $request->session()->get('cart_adjustment_list');
    //     foreach ($cart_list as $key => $value) {
    //     $cart_purchase_list_ar = array(
    //         "product_id" => $value['product_id'],
    //         "sku" => $value['sku'],
    //         "action_type" => $request->action_type,
    //         "name" => $value['name'],
    //         "quantity" => $value['quantity'],
    //         "changble_quantity" => $$request->changble_quantity,
    //     );
    // }
    //         $request->session()->put('cart_adjustment_list', $cart_purchase_list_ar);
    // }

    public function quantity_adjustment_product_delete(Request $request)
    {
        /** @var AdjustmentCartService $cartService */
        $cartService = app(AdjustmentCartService::class);

        if ($request->product_id == null && $request->clear_cart == true) {
            $cartService->clearCart();
            return 'done';
        }

        $product_id = $request->product_id;

        if ($cartService->cartIsEmpty()) {
            return 0;
        }

        $cartItems = $cartService->removeFromCart($product_id);

        return response()->json($cartItems);
    }

    public function update_adjustment_details(Request $request)
    {
        // return $request->all();
        $product_id = $request->product_id;
        $warehouse_id = $request->warehouse_id;
        $changble_quantity = $request->changble_quantity ? $request->changble_quantity : 1;
        $action_type = $request->action_type;
        // $type = $request->type;

        $product_details = Product::join('product_prices', 'product_prices.product_id', '=', 'products.id')
            ->where('products.id', $product_id)
            ->where('product_prices.warehouse_id', $warehouse_id)
            ->first();
        if ($product_details) {
            $adjustment_warehouse = $request->session()->get('adjustment_warehouse');
            if (!$adjustment_warehouse) {
                $adjustment_warehouses = array(

                    "warehouse_id" => $warehouse_id,

                );
                $request->session()->put('adjustment_warehouse', $adjustment_warehouses);
            }
            $cart_list = $request->session()->get('update_adjustment_list');
            if (!$cart_list) {

                $update_adjustment_list[] = array(
                    "product_id" => $product_details->product_id,
                    "sku" => $product_details->sku,
                    "name" => $product_details->name,
                    "action_type" => $action_type,
                    "quantity" => $product_details->quantity,
                    "changble_quantity" => 1
                );
                $request->session()->put('update_adjustment_list', $update_adjustment_list);
            } else {

                $product_has = 0;
                foreach ($cart_list as $key => $value) {

                    if ($value['product_id'] == $product_id) {


                        $cart_purchase_list_ar = array(
                            "product_id" => $product_details->product_id,
                            "sku" => $product_details->sku,
                            "action_type" => $action_type,
                            "name" => $product_details->name,
                            "quantity" => $product_details->quantity,
                            "changble_quantity" => $request->changble_quantity
                        );
                        $product_has = 1;
                    } else {

                        $cart_purchase_list_ar = array(
                            "product_id" => $value['product_id'],
                            "sku" => $value['sku'],
                            "action_type" => $value['action_type'],
                            "name" => $value['name'],
                            "quantity" => $value['quantity'],
                            "changble_quantity" => $value['changble_quantity'],
                        );
                    }
                    $update_adjustment_list[] = $cart_purchase_list_ar;
                }

                $request->session()->forget('update_adjustment_list');

                $request->session()->put('update_adjustment_list', $update_adjustment_list);

                if ($product_has == 0) {
                    $update_adjustment_list = array(
                        "product_id" => $product_details->product_id,
                        "name" => $product_details->name,
                        "sku" => $product_details->sku,
                        "action_type" => $action_type,
                        "quantity" => $product_details->quantity,
                        "changble_quantity" => $changble_quantity
                    );
                    $request->session()->push('update_adjustment_list', $update_adjustment_list);
                }
            }
            //$request->session()->forget('cart_purchase_list');
            //return $cart_purchase_list;

            return response()->json($product_details);
        } else {
            $request->session()->forget('adjustment_warehouse');
            $request->session()->forget('update_adjustment_list');

            return redirect()->route('admin.quantity_adjustments.create')
                ->with('info', 'Adjustment Reset Successfully!');
        }
    }

    function update_quantity_adjustment_product_delete(Request $request)
    {
        $product_id = $request->product_id;
        $cart_list = $request->session()->get('update_adjustment_list');
        if (!$cart_list) {
            $request->session()->forget('update_adjustment_list');
            return 0;
        } else {
            $quantity_adjustment_list_pp = Session::get('update_adjustment_list');
            foreach ($quantity_adjustment_list_pp as $key => $value) {

                if ($value['product_id'] == $product_id) {
                } else {

                    $quantity_adjustment_list_ar = array(
                        "product_id" => $value['product_id'],
                        "sku" => $value['sku'],
                        "name" => $value['name'],
                        "quantity" => $value['quantity'],
                        "changble_quantity" => $value['changble_quantity'],
                        "action_type" => $value['action_type']
                    );
                    $update_adjustment_list[] = $quantity_adjustment_list_ar;
                }
            }
            $request->session()->forget('update_adjustment_list');

            $request->session()->put('update_adjustment_list', $update_adjustment_list);
            return $update_adjustment_list;
            return response()->json($update_adjustment_list);
        }
    }

    public function update_adjustment_details_session_forget(Request $request)
    {
        $request->session()->forget('update_adjustment_list');

        return redirect()->back()
            ->with('info', 'Adjustment Reset Successfully!');
    }

    public function create_adjustment_otp(Request $request)
    {

        // Get the current user ID
        $userId = Auth::user()->id;

        // Check if the user has created an OTP in the last 15 minutes
        $recentOtp = AdjustmentOtp::where('user_id', $userId)
            ->where('created_at', '>=', Carbon::now()->subMinutes(15))
            ->first();

        // if ($recentOtp) {
        //     return response()->json(['message' => 'You have already created an OTP in the last 15 minutes. Please wait before creating another.']);
        // }

        // Generate a random 3-letter and 3-digit OTP
        $letters = Str::random(3);
        $digits = str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
        $otp = $letters . $digits;

        //check last 15 minite same user create any otp
        $time = Carbon::now()->addMinutes(15);

        //save data
        if ($recentOtp) {
            $data = $recentOtp;
        } else {
            $data = AdjustmentOtp::create([
                'user_id' => Auth::user()->id,
                'otp' => $otp,
                'end_time' => Carbon::now()->addMinutes(15),
            ]);
        }

        if ($data) {
            return response()->json(['data' => $data], 200);
        } else {
            return response()->json(['message' => 'OTP not send.']);
        }
    }
    public function adjustment_otp(Request $request)
    {
        $per_page = $request->per_page ?? 100;
        //save data
        $data = AdjustmentOtp::with('user')->orderBy('id', 'DESC')->paginate($per_page)
            ->withQueryString();

        return view('admin.pages.product.adjustment_otp', compact('data'));
    }


    public function check_adjustment_otp(Request $request)
    {

        if ($request->otp) {
            $findOtp = AdjustmentOtp::where('otp', request()->otp)->first();
            if ($findOtp && Carbon::now()->lessThanOrEqualTo(Carbon::parse($findOtp->end_time))) {
                $otp = $request->otp;
                return response()->json(['message' => 'OTP match successfully', 'otp' => $otp]);
            } else {
                return response()->json(['message' => 'OTP not found or expired']);
            }
        }

        return response()->json(['message' => 'OTP not found']);
    }
}
