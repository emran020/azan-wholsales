<?php

namespace App\Http\Requests\Sales;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRefundRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'order_id'               => 'required|numeric|exists:product_orders,id',
            'customer_refund_amount' => 'required|numeric|min:0.01',
            'payment_method'         => 'required_unless:fund_type,adjustment|nullable|string|in:cash,bank,bkash,nagad,rocket,other',
            'date'                   => 'required|date',
            'fund_type'              => 'nullable|string|in:refund,adjustment',
            'refund_type'            => 'nullable|string|in:order_return,cancellation,excess_payment,adjustment',
            'return_id'              => 'nullable|numeric|exists:product_returns,id',
            'with_delivery_charge'   => 'nullable',
            'bank_name'              => 'nullable|string|max:100',
            'account_number'         => 'nullable|string|max:100',
            'transaction_reference'  => 'nullable|string|max:100',
            'reason'                 => 'nullable|string|max:1000',
            'return_url'             => 'nullable|string|max:2000',
            'page'                   => 'nullable',
            'search_keyword'         => 'nullable|string',
            'per_page_filter'        => 'nullable',
            'shop_filter'            => 'nullable',
            'warehouse_id_filter'    => 'nullable',
            'reseller_id_filter'     => 'nullable',
        ];
    }
}
