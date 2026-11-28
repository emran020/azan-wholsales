<?php

namespace App\Http\Controllers;

use App\Models\ProductColor;
use Illuminate\Http\Request;

class ProductColorController extends Controller
{
	function __construct()
    {
        $this->middleware('permission:color-list|color-create|color-edit|color-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:color-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:color-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:color-delete', ['only' => ['destroy']]);
    }
   
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;

        $productcolor_query = ProductColor::with('files');

        if ($request->keyword) {
            $productcolor_query->where('name', 'LIKE', '%'. $request->keyword . '%');
        }

        $productcolor=$productcolor_query->orderBy('id', 'DESC')->paginate($per_page)->withQueryString();
        return view('admin.pages.settings.productcolor.index', compact('productcolor','per_page'));
    }

   
    public function create()
    {
        //
    }

    
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'color_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $product_color = [
            'name' => $request->name,
            'status' => 1,
        ];
        // return $blog;
        ProductColor::create($product_color);
        return redirect()->route('admin.productcolor.index')->with('success', 'Product Color Created successfully!');
    }

    
    public function show($id)
    {
        //
    }

   
    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $product_color = ProductColor::find($id);
            $view = view('admin.pages.settings.productcolor.updateform', compact('product_color'))->render();
            return response()->json(['html' => $view]);
        }
    }

    
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'color_image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $oldData = ProductColor::find($id);

        $product_color = [
            'name' => $request->name,
        ];

        // return $warehouseData;
        // Model-instance update (not a query-builder mass update) so the
        // `saved` event fires and HasS3Upload picks up an uploaded image.
        $oldData->update($product_color);

        return redirect()->route('admin.productcolor.index')->with('info', 'Color Updated Successfully!');
    }

   
    public function destroy($id)
    {
        // $product_color = ProductColor::find($id);
        // if ($product_color->color_image) {
        //     Storage::delete('public' . $product_color->color_image);
        // }
        ProductColor::destroy($id);
        return redirect()->back()->with('error', 'Color Deleted successfully!');
    }

    public function status($id)
    {
        $color = ProductColor::find($id);
        if ($color->status == 0) {
            ProductColor::where('id', $id)->update(['status'=>1]);
        } else {
            ProductColor::where('id', $id)->update(['status'=>0]);
        }
        return redirect()->route('admin.productcolor.index')->with('success', 'Product Color Update successfully!');
    }
}
