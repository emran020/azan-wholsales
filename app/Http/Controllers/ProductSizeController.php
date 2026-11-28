<?php

namespace App\Http\Controllers;

use App\Models\ProductSize;
use Illuminate\Http\Request;
use App\Helper\File;
use Illuminate\Support\Facades\Storage;

class ProductSizeController extends Controller
{
    use file;
    function __construct()
    {
        $this->middleware('permission:product-size-list|product-size-create|product-size-edit|product-size-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:product-size-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:product-size-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:product-size-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 5;

        $productsize = ProductSize::orderBy('id', 'DESC')->paginate($per_page);
        return view('admin.pages.settings.productsize.index', compact('productsize'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $this-> validate($request, [
            'name' => 'required',
        ]);
        
        $product_size = [
            'name' => $request->name,
            'status' => 1,
        ];

        ProductSize::create($product_size);
        return redirect()->route('admin.productsize.index')->with('success', 'Product Size Created successfully!');
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $product_size = ProductSize::findOrFail($id);
            $view = view('admin.pages.settings.productsize.updateform', compact('product_size'))->render();
            return response()->json(['html' => $view]);
        }
            
    }

    public function update(Request $request, $id)
    {
        $this -> validate($request, [
            'name' => 'required',
        ]);

        $product_size = [
            'name' => $request->name,
        ];

        ProductSize::where('id', $id)->update($product_size);
        return redirect()->route('admin.productsize.index')->with('info', 'Size Updated Successfully!');

    }

    public function destroy($id)
    {
        $product_size = ProductSize::findOrFail($id);
        
        ProductSize::destroy($id);
        return redirect()->back()->with('error', 'Size Deleted successfully!');
    }

    public function status($id)
    {
        $size = ProductSize::find($id);
        if ($size->status == 0) {
            ProductSize::where('id', $id)->update(['status'=>1]);
        } else {
            ProductSize::where('id', $id)->update(['status'=>0]);
        }
        return redirect()->route('admin.productsize.index')->with('success', 'Product Size Update successfully!');
    }
}
