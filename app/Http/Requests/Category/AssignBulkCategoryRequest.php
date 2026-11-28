<?php

declare(strict_types=1);

namespace App\Http\Requests\Category;

use Illuminate\Validation\Rule;

class AssignBulkCategoryRequest extends FilterBulkCategoryImportRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'target_category_ids'    => ['required', 'array', 'min:1'],
            'target_category_ids.*'  => ['integer', 'exists:categories,id'],
            'assign_mode'            => ['required', 'string', Rule::in(['attach', 'sync'])],
            'select_all'             => ['nullable', 'boolean'],
            'product_ids'            => ['nullable', 'array'],
            'product_ids.*'          => ['integer', 'min:1'],
            'excluded_product_ids'   => ['nullable', 'array'],
            'excluded_product_ids.*' => ['integer', 'min:1'],
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'target_category_ids.required' => 'Please select at least one category to assign.',
            'target_category_ids.min'      => 'Please select at least one category to assign.',
        ];
    }

    /**
     * @return array<int, int>
     */
    public function categoryIds(): array
    {
        return array_values(array_unique(array_filter(
            array_map('intval', (array) $this->input('target_category_ids', [])),
            static fn (int $id): bool => $id > 0
        )));
    }

    public function assignMode(): string
    {
        return (string) $this->input('assign_mode', 'attach') === 'sync' ? 'sync' : 'attach';
    }

    public function selectAll(): bool
    {
        return $this->boolean('select_all');
    }

    /**
     * @return array<int, int>
     */
    public function productIds(): array
    {
        return array_values(array_unique(array_filter(
            array_map('intval', (array) $this->input('product_ids', [])),
            static fn (int $id): bool => $id > 0
        )));
    }

    /**
     * @return array<int, int>
     */
    public function excludedProductIds(): array
    {
        return array_values(array_unique(array_filter(
            array_map('intval', (array) $this->input('excluded_product_ids', [])),
            static fn (int $id): bool => $id > 0
        )));
    }
}
