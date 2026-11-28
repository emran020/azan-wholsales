<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class GetCustomersByWarehouse extends Controller
{
    public function __invoke(Request $request, $id)
    {
        $warehouse_id = $id;
        $search = $request->get('q', '');

        $customers = Customer::when($warehouse_id !== 'all' && $warehouse_id !== 'null', function($query) use ($warehouse_id) {
            $query->whereHas('product_orders', function ($q) use ($warehouse_id) {
                $q->where('warehouse_id', $warehouse_id);
            });
        })
        ->select('id', 'name', 'phone','email')
        ->where('name', '!=', '')
        ->when($search, function ($q) use ($search) {
            $q->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('phone', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        })
        ->orderBy('name', 'ASC')
        ->take(40)
        ->get();

        return response()->json($customers->map(fn($c) => [
            'id' => $c->id,
            'text' => $c->name . ' (' . $c->phone . ')'
        ]));
    }
}
