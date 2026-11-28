<?php

namespace App\Http\Controllers;

use App\Models\ProductDelivery;
use App\Models\ProductOrder;
use App\Models\ProductOrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PDF;

class ProductDeliveryController extends Controller
{
    function __construct()
    {
        //permission for delivery
        $this->middleware('permission:delivery-list|delivery-create|delivery-edit|delivery-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:delivery-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:delivery-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delivery-delete', ['only' => ['destroy']]);

        //permission for status change
        $this->middleware('permission:status', ['only' => ['status']]);
    }

    public function index(Request $request)
    {
        $delivery = ProductDelivery::orderBy('id', 'DESC')
            ->with('product_order', 'user')
            ->get();
        return view('admin.pages.delivery.index', compact('delivery'));
    }

    public function create()
    {
        $delivery_man = User::whereHas(
            'roles',
            function ($q) {
                $q->where('name', 'Delivery-Man');
            }
        )->get();
        return view('admin.pages.delivery.create', compact('delivery_man'));
    }

    public function store(Request $request)
    {
        $condition = $request->product_order_id;
        if (is_array($condition) || is_object($condition)) {
            foreach ($condition as $key => $condition) {
                $delivery = new ProductDelivery;
                $delivery->product_order_id = $request->product_order_id[$key];
                $delivery->created_at = $request->order_date;
                $delivery->user_id = $request->delivery_man;
                $delivery->created_by = Auth::user()->id;
                $delivery->save();
            }
            return redirect()->route('admin.delivery.index')->with('success', 'Delivery Created successfully!');
        } else {
            return back()->with('error', "Please select must be one order.");
        }
    }


    public function show(Request $request, $id)
    {

        $result = ProductOrder::with([
            'customer' => function ($query) {
                $query->with('customer_address');
            }, 'order_items', 'warehouse', 'product_delivery'
            => function ($query) {
                $query->with('user');
            }
        ])->findOrFail($request->id);
        $view = view('admin.pages.delivery.delivery-details', compact('result'))->render();
        return response()->json(['html' => $view]);
    }


    public function edit(ProductDelivery $productDelivery)
    {
        //
    }


    public function update(Request $request, ProductDelivery $productDelivery)
    {
        //
    }

    public function destroy(ProductDelivery $productDelivery)
    {
        //
    }

    public function search_delivery(Request $request)
    {
        $product_orders = [];
        $search_result = $request->term;
        if ($search_result != "") {
            $result =  explode('-', $search_result);
        }
        // $search_result = ltrim($search_result,'0'); //it's also working
        $search_result = intval($result[2]);

        $product_delivery = ProductDelivery::where('product_order_id', $search_result)->first();

        if ($product_delivery) {
            $order = "Already added this order";
            $results[] = array('value' =>  $order, 'data' => 0);
            return response()->json($results);
        } else {
            $product_orders = ProductOrder::select("id", "order_date")
                ->where('id', 'LIKE', "%$search_result%")
                ->get();

            if ($product_orders->isEmpty()) {
                $order = "Order Not Found";
                $results[] = array('value' =>  $order, 'data' => 0);
                return response()->json($results);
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
            }
        }
    }

    public function details(Request $request)
    {

        $quantitytSum = ProductOrderItem::selectRaw('sum(quantity)')
            ->whereColumn('product_order_id', 'product_orders.id')
            ->getQuery();
        if ($request->id == 0) {
            $details['id'] = $request->id;
            return response()->json($details);
        } else {
            $details = ProductOrder::select('product_orders.*')
                ->selectSub($quantitytSum, 'totalQuantity')
                ->where('id', $request->id)
                ->first();
            return response()->json($details);
        }
    }

    public function status(Request $request, $id)
    {
        ProductDelivery::where('id', $id)->update(array('delivery_status' => $request->delivery_status, 'reason_status' => $request->reason_status));
        return redirect()->route('admin.delivery.index')->with('success', 'Delivery Status change successfully!');
    }

    public function generatePDF(Request $request, $id)
    {

        $result = ProductOrder::with([
            'customer' => function ($query) {
                $query->with('customer_address');
            }, 'order_items', 'warehouse', 'product_delivery'
            => function ($query) {
                $query->with('user');
            }
        ])->findOrFail($request->id);

        view()->share('result', $result);
        $pdf = PDF::loadView('admin.pages.delivery.myPDF', $result);
        return $pdf->download('Delivery' . $result->order_date.'-'. $result->id.'.pdf');
    }
}
