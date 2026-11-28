<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockMismatchRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'quantity_reason' => ['required', Rule::in(['lost','expired','damage','both'])],

            'quantity_issue' => ['required','array'],
            'quantity_issue.*' => ['nullable','integer','min:1'],

            'issue_note' => ['required','array'],
            'issue_note.*' => ['nullable','string'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            $reason = $this->input('quantity_reason');

            $quantities = $this->input('quantity_issue', []);
            $notes = $this->input('issue_note', []);


            // Count only filled rows
            $filledIndexes = [];

            foreach ($quantities as $i => $qty) {
                if (!empty($qty)) {
                    $filledIndexes[] = $i;
                }
            }

            $filledCount = count($filledIndexes);

            if ($reason === 'both' && $filledCount < 2) {
                $validator->errors()->add(
                    'quantity_issue',
                    'At least 2 rows must be filled for BOTH.'
                );
            }

            if (in_array($reason, ['lost','expired','damage']) && $filledCount !== 1) {
                $validator->errors()->add(
                    'quantity_issue',
                    'Only one row should be filled for selected reason.'
                );
            }


            foreach ($filledIndexes as $i) {
                if (empty($notes[$i])) {
                    $validator->errors()->add(
                        "issue_note.$i",
                        'Issue note is required when quantity is given.'
                    );
                }
            }

        });
    }
}
