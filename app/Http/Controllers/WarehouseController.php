<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductOrderItem;
use App\Models\ProductPrice;
use App\Models\ProductReturnItem;
use App\Models\PurchaseItem;
use App\Models\PurchaseReturnItem;

class WarehouseController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:warehouses-list|warehouses-create|warehouses-edit|warehouses-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:warehouses-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:warehouses-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:warehouses-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $warehouses = Warehouse::with('files')->get();
        return view('admin.pages.settings.warehouse.index', compact('warehouses'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            // 'map' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            // 'code' => 'required',
            // 'name' => 'required',
            // 'phone' => 'required',
            // 'email' => 'required',
            // 'address' => 'required',
        ]);
        $warehouseData = [
            'code' => $request->code,
            'name' => $request->name,
            'type' => $request->type,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
        ];

        $warehouse = Warehouse::create($warehouseData);
        $products = Product::all('id');
        foreach ($products as $product) {
            ProductPrice::create([
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'price' => 0,
                'quantity' => 0,
                'offer_price' => 0,
                'offer_start_date' => 0,
                'offer_end_date' => 0,
                'tier_price_one' => 0,
                'tier_quantity_one' => 0,
                'tier_price_two' => 0,
                'tier_quantity_two' => 0,
                'tier_price_three' => 0,
                'tier_quantity_three' => 0,
                'status' => 1,
            ]);
        }

        return redirect()->route('admin.warehouses.index')->with('success', 'Warehouse Created successfully!');
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $warehouse = Warehouse::findOrFail($id);
            $view = view('admin.pages.settings.warehouse.updateform', compact('warehouse'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            // 'map' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            // 'code' => 'required',
            'name' => 'required',
            // 'phone' => 'required',
            // 'email' => 'required',
            // 'address' => 'required',
        ]);

        $oldData = Warehouse::find($id);

        $warehouseData = [
            'code' => $request->code,
            'name' => $request->name,
            'type' => $request->type,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
        ];

        // return $warehouseData;

        // Model-instance update (not a query-builder mass update) so the
        // `saved` event fires and HasS3Upload picks up an uploaded photo.
        $oldData->update($warehouseData);

        return redirect()->route('admin.warehouses.index')->with('info', 'Warehouse Updated Successfully!');
    }

    public function destroy($id)
    {
        $purchase_item = PurchaseItem::where('warehouse_id', $id)->first('warehouse_id');
        $sales_item = ProductOrderItem::where('warehouse_id', $id)->first('warehouse_id');
        $return_item = ProductReturnItem::where('warehouse_id', $id)->first('warehouse_id');
        $purchase_return_item = PurchaseReturnItem::where('warehouse_id', $id)->first('warehouse_id');


        if ($purchase_item || $sales_item || $return_item || $purchase_return_item) {
            return redirect()->back()->with('error', 'Warehouse can not be deleted as it has purchase item, sales item, return item, purchase return item attachment.');
        } else {
            Warehouse::destroy($id);
            return redirect()->back()->with('error', 'Warehouse Deleted successfully!');
        }
    }
    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        Warehouse::findOrFail($request->warehouse_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'Warehouse Status change successfully');
    }
}
