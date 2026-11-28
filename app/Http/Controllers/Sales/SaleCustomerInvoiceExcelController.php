<?php

namespace App\Http\Controllers\Sales;

use App\Exports\Sale\SalesCustomerInvoiceExport;
use App\Http\Controllers\Controller;
use App\Models\ProductOrder;
use App\Models\ProductReturn;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class SaleCustomerInvoiceExcelController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, ProductOrder $sale)
    {
        $id = $sale->id;
        $product_order = ['print_status' => 1];

        $sale->update($product_order);

        $data = ProductOrder::with('order_items', 'area', 'district', 'warehouse', 'user')->findOrFail($id);
        $sales_return = ProductReturn::with(['customer', 'user', 'warehouse', 'product_return_item' => function ($q) {
            $q->with(['product' => function ($q) {
                $q->with('brand');
            }]);
        }])->where('order_id', $id)->get();

        return Excel::download(new SalesCustomerInvoiceExport($data, $sales_return), 'Invoice-' . $sale->id . '.xlsx');
    }
}
