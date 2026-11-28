<?php

namespace App\Http\Controllers;

use App\Models\Homeoffer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OfferController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:homeoffer-list|homeoffer-create|homeoffer-edit|homeoffer-delete', ['only' => ['index', 'show', 'singleData']]);
        $this->middleware('permission:homeoffer-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:homeoffer-edit', ['only' => ['edit', 'update', 'activeInactive']]);
        $this->middleware('permission:homeoffer-delete', ['only' => ['destroy', 'delete']]);
    }
    public function index()
    {
        $data['offers'] = Homeoffer::with('files')->where('web_id','!=',0)->get();
        return view('admin.pages.frontend.homeoffer.index', $data);
    }
    public function singleData($id)
    {
        $offer=Homeoffer::find($id);
		$products = Product::select('id','name', 'sku','slug')->with(['productPrices' => function ($query) {
                $query->select('id','product_id', 'warehouse_id','price_2','offer_price_2','offer_start_date_2','offer_end_date_2')->where('warehouse_id', 1)->get();
            }, 'productImages' => function ($query) {
                $query->select('id','product_id', 'web_id','image','large_image','image_thumb','status')->where('web_id', 2);
            }])
			->whereIn('id', explode(',', $offer->product_ids))
			->get();

		$offer->products = $products;

		return $data['edit'] = $offer;

    }
    public function create()
    {
        return view('admin.pages.frontend.homeoffer.create_or_edit');
    }
    public function store(Request $request)
    {
        //return $request;
        $this->validate($request, [
            'web_id' => 'required|in:1,2',
            'title' => 'required',
            'description' => 'required',
            'price_text' => 'required',
            'button_text' => 'required',
            'start_date_time' => 'required',
            'end_date_time' => 'required',
            'button_link' => 'required',
            'product_id'       => 'required|array|min:1',      // ✅ must have value
            'product_id.*'     => 'required|numeric|distinct'  // optional: validate each ID
        ]);

		$start_date_time = Carbon::parse($request->start_date_time)->format('Y-m-d H:i:s');
		$end_date_time   = Carbon::parse($request->end_date_time)->format('Y-m-d H:i:s');


        $homeoffer = [
            'title' => $request->title,
            'description' => $request->description,
            'price_text' => $request->price_text,
            'button_text' => $request->button_text,
            'start_date_time' => $start_date_time,
            'end_date_time' => $end_date_time,
            'button_link' => $request->button_link,
            'product_ids' => implode(',', $request->product_id),
            'web_id' => $request->web_id,
            'status'=>0
        ];
        // return $page;
        Homeoffer::create($homeoffer);
        return redirect()->route('admin.homeoffer.index')->with('success', 'Data Created successfully!');

    }
    public function edit($id)
    {
        $data['edit'] = $this->singleData($id);
        //return $data;
        return view('admin.pages.frontend.homeoffer.create_or_edit',$data);
    }
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'web_id' => 'required|in:1,2',
            'title' => 'required',
            'description' => 'required',
            'price_text' => 'required',
            'button_text' => 'required',
            'start_date_time' => 'required',
            'end_date_time' => 'required',
            'button_link' => 'required',
            // 'product_id'       => 'required|array|min:1',      // ✅ must have value
            // 'product_id.*'     => 'required|numeric|distinct'  // optional: validate each ID
        ]);

        $oldData = Homeoffer::find($id);

		$product_id = $request->product_id ? implode(',', $request->product_id) : $oldData->product_ids;

		$homeoffer = [
			'title'          => $request->title,
			'description'    => $request->description,
			'price_text'     => $request->price_text,
			'button_text'    => $request->button_text,
			'start_date_time'=> Carbon::parse($request->start_date_time)->format('Y-m-d H:i:s'),
			'end_date_time'  => Carbon::parse($request->end_date_time)->format('Y-m-d H:i:s'),
			'button_link'    => $request->button_link,
			'product_ids'    => $product_id,
			'web_id'         => $request->web_id
		];

		// Model-instance update (not a query-builder mass update) so the
		// `saved` event fires and HasS3Upload picks up an uploaded image.
		$oldData->update($homeoffer);


        return redirect()->route('admin.homeoffer.index')->with('info', 'Data Updated Successfully!');
    }
    public function delete($id)
    {
        Homeoffer::destroy($id);
        return redirect()->back()->with('error', 'Data Deleted successfully!');
    }

    public function activeInactive(Request $request,$id)
    {
        Homeoffer::findOrFail($id)->update(array('status' =>$request->status));
        return redirect()->back() ->with('info', 'Status change successfully');
    }
}
