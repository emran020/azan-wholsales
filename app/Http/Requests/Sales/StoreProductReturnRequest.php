<?php

namespace App\Http\Requests\Sales;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductReturnRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Add policy check if needed
    }

    public function rules()
    {
        return [
            'product_id' => 'required|array',
            'product_id.*' => 'required|numeric',
            'quantity' => 'required|array',
            'quantity.*' => 'nullable|numeric|min:0',
            'unit_price' => 'required|array',
            'unit_price.*' => 'nullable|numeric|min:0',
            'price' => 'required|array',
            'return_date' => 'required|date',
            'biller_id' => 'required|numeric',
            'is_with_delivery_charge' => 'nullable',
            'delivery_charge_amount'  => 'nullable|numeric|min:0',
            'deleveryChearge'         => 'nullable',
            'is_with_discount'        => 'nullable',
            'with_discount'           => 'nullable',
            'order_discount'          => 'nullable|numeric|min:0',
            'discount_amount'         => 'nullable|numeric|min:0',
        ];
    }
}
