<?php

namespace App\Http\Requests\MedicinePurchase;

use App\Models\Product;
use App\Services\MedicinePurchase\MedicinePurchaseCalculator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreMedicinePurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPercent = $this->input('mpo_discount_type') === MedicinePurchaseCalculator::MPO_PERCENT;

        return [
            'purchase_date' => ['required', 'date'],
            'reference_no' => ['nullable', 'string', 'max:191'],
            'warehouse_id' => ['required', 'integer', Rule::exists('warehouses', 'id')->where('status', 1)],
            'supplier_id' => ['required', 'integer', Rule::exists('suppliers', 'id')->whereNull('deleted_at')],
            'status' => ['required', Rule::in([1, 3])],

            'mpo_discount_type' => ['required', Rule::in([MedicinePurchaseCalculator::MPO_PERCENT, MedicinePurchaseCalculator::MPO_FLAT])],
            'mpo_discount_value' => array_filter(['nullable', 'numeric', 'min:0', $isPercent ? 'max:100' : null]),

            'paid' => ['nullable', 'numeric', 'min:0'],
            'payment_gateway' => [
                Rule::requiredIf(fn () => (float) $this->input('paid') > 0),
                'nullable',
                Rule::in(['cash', 'check', 'bkash', 'nagad', 'rocket']),
            ],
            'transaction_id' => ['nullable', 'string', 'max:191'],
            'payment_term' => ['nullable', 'string', 'max:191'],
            'due_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:255'],

            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required', 'integer', 'distinct',
                Rule::exists('products', 'id')->where('product_type', 4)->whereNull('deleted_at'),
            ],
            'items.*.batch_no' => ['nullable', 'string', 'max:100'],
            'items.*.exp_date' => ['nullable', 'date'],
            'items.*.box' => ['nullable', 'numeric', 'gt:0'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.free_qty' => ['nullable', 'integer', 'min:0'],
            'items.*.tp' => ['required', 'numeric', 'gt:0'],
            'items.*.r_discount' => ['nullable', 'numeric', 'min:0'],
            'items.*.f_discount_percent' => ['nullable', 'numeric', 'between:0,100'],
            'items.*.vat_percent' => ['nullable', 'numeric', 'between:0,100'],
            'items.*.vat_on_free' => ['nullable', 'boolean'],
        ];
    }

    public function after(MedicinePurchaseCalculator $calculator): array
    {
        return [
            function (Validator $validator) use ($calculator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $lines = $calculator->lines($this->input('items', []));
                $productIds = array_values(array_filter(array_column($this->input('items', []), 'product_id')));
                $boxSizes = Product::whereIn('id', $productIds)->pluck('box_size', 'id');

                // The calculator caps R.Disc at the TP amount; tell the user instead of silently capping.
                foreach ($this->input('items', []) as $key => $item) {
                    $productId = (int) ($item['product_id'] ?? 0);
                    if (empty($boxSizes[$productId])) {
                        $box = (float) ($item['box'] ?? 0);
                        $qty = (int) ($item['quantity'] ?? 0);
                        if ($box <= 0) {
                            $validator->errors()->add("items.{$key}.box", 'Box is required when box size is not set on the medicine.');
                        } elseif ($qty < $box) {
                            $validator->errors()->add("items.{$key}.quantity", 'Base unit quantity must be at least the box quantity.');
                        }
                    }

                    if ((float) ($item['r_discount'] ?? 0) > $lines[$key]['r_discount'] + 0.001) {
                        $validator->errors()->add("items.{$key}.r_discount", 'R.Disc cannot be more than the TP amount after F.Disc.');
                    }
                }

                $totals = $calculator->totals(
                    $lines,
                    $this->input('mpo_discount_type'),
                    $this->input('mpo_discount_value', 0)
                );

                if ($this->input('mpo_discount_type') === MedicinePurchaseCalculator::MPO_FLAT
                    && (float) $this->input('mpo_discount_value', 0) > $totals['mpo_base'] + 0.001) {
                    $validator->errors()->add('mpo_discount_value', 'MPO discount cannot be more than the net TP amount.');
                }

                if ((float) $this->input('paid', 0) > $totals['grand_total'] + 0.001) {
                    $validator->errors()->add('paid', 'Paid amount cannot be more than the grand total.');
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'supplier_id' => 'supplier',
            'warehouse_id' => 'warehouse',
            'mpo_discount_value' => 'MPO discount',
            'items' => 'medicine items',
            'items.*.product_id' => 'medicine',
            'items.*.box' => 'box',
            'items.*.quantity' => 'quantity',
            'items.*.free_qty' => 'free qty',
            'items.*.tp' => 'TP',
            'items.*.r_discount' => 'R.Disc',
            'items.*.f_discount_percent' => 'F.Disc %',
            'items.*.vat_percent' => 'VAT %',
            'items.*.exp_date' => 'expiry date',
            'items.*.batch_no' => 'batch no',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Please add at least one medicine.',
        ];
    }
}
