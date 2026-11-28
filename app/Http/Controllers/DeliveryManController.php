<?php

namespace App\Http\Controllers;

use App\Models\ProductDelivery;
use App\Models\ProductOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeliveryManController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:delivery_man-list|delivery_man-create|delivery_man-edit|delivery_man-delete', ['only' => ['index', 'show', 'deliverymanStatus']]);
        $this->middleware('permission:delivery_man-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:delivery_man-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delivery_man-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $orders = ProductDelivery::orderBy('id', 'DESC')->where('user_id', Auth::user()->id)->get();
        return view('admin.pages.deliveryman.index', compact('orders'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Request $request, $id)
    {
        $result = ProductOrder::with([
            'customer', 'order_items', 'product_delivery'
            => function ($query) {
                $query->with('user');
            }
        ])->findOrFail($request->id);
        $view = view('admin.pages.deliveryman.delivery-details', compact('result'))->render();
        return response()->json(['html' => $view]);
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
        //
    }

    public function profile()
    {
        $deliver_man_profile = Auth::user();
        return view('admin.pages.deliveryman.profile',compact('deliver_man_profile'));
    }

    public function deliverymanStatus(Request $request, $id)
    {

        ProductDelivery::where('id', $id)->update(array('delivery_status' => $request->delivery_status, 'reason_status' => $request->reason_status));
        return redirect()->route('admin.delivery_man.index')->with('success', 'Delivery Status change successfully!');
    }
}
