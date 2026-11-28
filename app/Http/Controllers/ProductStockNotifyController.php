<?php

namespace App\Http\Controllers;

use App\Models\StockNotify;
use Illuminate\Http\Request;

class ProductStockNotifyController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:stock-notifications-list', ['only' => ['index']]);
         $this->middleware('permission:stock-notifications-create', ['only' => ['create','store']]);
         $this->middleware('permission:stock-notifications-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:stock-notifications-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 25;

        $data_query = StockNotify::with('product', 'customer');

        if ($request->web_id) {
            $data_query->where('web_id', $request->web_id);
        }

        if ($request->start_date) {
            $data_query->where('date', '>=', $request->start_date);
        }
        if ($request->start_date) {
            $data_query->where('date', '<=', $request->end_date);
        }
        
        if ($request->keyword) {
            $data_query->whereHas('product', function($query) use ($request) {
                $query->where('sku', 'LIKE', '%'.$request->keyword.'%');
            });
        }

        $data = $data_query->latest()->paginate($per_page)
            ->withQueryString();

        return view('admin.pages.stock_notify.index', compact('data', 'per_page'));
    }
}
