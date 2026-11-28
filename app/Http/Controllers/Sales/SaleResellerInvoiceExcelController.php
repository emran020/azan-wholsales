<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\ProductOrder;
use App\Models\ProductReturn;
use App\Exports\Sale\SalesResellerInvoiceExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class SaleResellerInvoiceExcelController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, ProductOrder $sale)
    {
        $id = $sale->id;
        $product_order = ['print_status' => 1];

        $sale->update($product_order);

        $data =  ProductOrder::with('order_items', 'area', 'district', 'warehouse', 'user')->findOrFail($id);
        $sales_return = ProductReturn::with(['customer', 'user', 'warehouse', 'product_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('order_id', $id)->get();

        return Excel::download(new SalesResellerInvoiceExport($data, $sales_return), 'Reseller-Invoice-' . $sale->id . '.xlsx');
    }
}
