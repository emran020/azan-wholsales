<?php

namespace App\Http\Requests\MedicinePurchase;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Autosave payload. Drafts are allowed to be incomplete, so only the shape is
 * checked here; StoreMedicinePurchaseRequest does the real validation.
 */
class SaveMedicinePurchaseDraftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'header' => ['nullable', 'array'],
            'items' => ['nullable', 'array', 'max:500'],
            'items.*' => ['array'],
            'items.*.product_id' => ['required', 'integer'],
        ];
    }
}
