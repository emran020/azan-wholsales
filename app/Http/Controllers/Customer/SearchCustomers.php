<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class SearchCustomers extends Controller {
    public function __invoke(Request $request)
    {
        $searchResult = $request->term;

        $peoples = Customer::select('id', 'name', 'phone')
            ->where('status', 1)
            ->where(function ($q) use ($searchResult) {
                $q->where('name', 'LIKE', "%{$searchResult}%")
                    ->orWhere('phone', 'LIKE', "%{$searchResult}%");
            })
            ->take(20)
            ->get();

        if ($peoples->isEmpty()) {
            return response()->json([
                [
                    'value'      => 'People Not Found!',
                    'data'       => 0,
                    'total_item' => 0,
                ]
            ]);
        }

        $total = $peoples->count();

        $results = $peoples->map(function ($person) use ($total) {
            return [
                'value'      => $person->name . ' -- ' . $person->phone,
                'data'       => $person->id,
                'total_item' => $total,
            ];
        });

        return response()->json($results);

    }
}
