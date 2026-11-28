<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class TestController extends Controller
{

    public function index(Request $request)
    {
        $products = Product::with([
            'brand',
            'categories',
            'unit',
            'productImages',
            'productPrices' => function ($query) {
                $query->with('warehouse');
            }
        ])
            ->where('product_type', 1)
            ->orderBy('id', 'DESC')
            ->withFilters($request->keyword)
            ->paginate(10);

        if ($request->ajax()) {
            // return $request->per_page;
            $products = Product::with([
                'brand',
                'categories',
                'unit',
                'productImages',
                'productPrices' => function ($query) {
                    $query->with('warehouse');
                }
            ])
                ->where('product_type', 1)
                ->orderBy('id', 'DESC')
                ->withFilters($request->keyword)
                ->paginate($request->per_page);
            $view = view('admin.pages.test.product-list', [
                'products' => $products
            ])->render();
            return response()->json(['html' => $view]);
        }else{
            return view('admin.pages.test.index', compact('products'));
        }
        
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        //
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
}
