<?php

declare(strict_types=1);

namespace App\Http\Requests\Category;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FilterBulkCategoryImportRequest extends FormRequest
{
    public const ALLOWED_SORTS = [
        'id_desc',
        'id_asc',
        'name_asc',
        'name_desc',
        'sku_asc',
        'sku_desc',
        'price_asc',
        'price_desc',
        'cost_asc',
        'cost_desc',
        'stock_desc',
        'stock_asc',
    ];

    public const ALLOWED_PER_PAGE = [25, 50, 100, 200];

    public const ADVANCED_FILTER_KEYS = [
        'warehouse_id',
        'stock_min',
        'stock_max',
        'generic_id',
        'product_form_id',
        'has_offer',
        'cold_chain',
        'flag',
        'date_from',
        'date_to',
    ];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        foreach (['category_id', 'category_all_ids'] as $field) {
            if ($this->has($field) && ! is_array($this->input($field))) {
                $single = trim((string) $this->input($field, ''));
                $this->merge([
                    $field => $single !== '' ? [$single] : [],
                ]);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'keyword'            => ['nullable', 'string', 'max:191'],
            'category_id'        => ['nullable', 'array'],
            'category_id.*'      => ['nullable', 'string', 'max:32'],
            'category_all_ids'   => ['nullable', 'array'],
            'category_all_ids.*' => ['nullable', 'integer', 'min:1'],
            'brand_id'        => ['nullable', 'string', 'max:32'],
            'product_type'    => ['nullable', 'string', Rule::in(['all', '1', '2', '3', '4'])],
            'generic_id'      => ['nullable', 'integer', 'min:1'],
            'product_form_id' => ['nullable', 'integer', 'min:1'],
            'warehouse_id'    => ['nullable', 'integer', 'min:1'],
            'stock_status'    => ['nullable', 'string', Rule::in(['in_stock', 'out_of_stock', 'low_stock'])],
            'stock_min'       => ['nullable', 'numeric', 'min:0'],
            'stock_max'       => ['nullable', 'numeric', 'min:0'],
            'price_min'       => ['nullable', 'numeric', 'min:0'],
            'price_max'       => ['nullable', 'numeric', 'min:0'],
            'has_offer'       => ['nullable', Rule::in(['0', '1'])],
            'status'          => ['nullable', Rule::in(['0', '1'])],
            'status_2'        => ['nullable', Rule::in(['0', '1'])],
            'cold_chain'      => ['nullable', Rule::in(['0', '1'])],
            'flag'            => ['nullable', 'string', Rule::in([
                'featured',
                'top_selling',
                'hide_shop',
                'hide_pos',
                'preorder_enabled',
                'age_restriction_enabled',
            ])],
            'date_from'       => ['nullable', 'date'],
            'date_to'         => ['nullable', 'date'],
            'sort'            => ['nullable', 'string', Rule::in(self::ALLOWED_SORTS)],
            'per_page'        => ['nullable', 'integer', Rule::in(self::ALLOWED_PER_PAGE)],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function filters(): array
    {
        $sort = (string) $this->input('sort', 'id_desc');
        if (! in_array($sort, self::ALLOWED_SORTS, true)) {
            $sort = 'id_desc';
        }

        $rawProductType = $this->has('product_type')
            ? trim((string) $this->input('product_type', ''))
            : '1';
        $productType = in_array($rawProductType, ['all', '1', '2', '3', '4'], true)
            ? $rawProductType
            : '1';

        $rawCategoryIds = $this->input('category_id', []);
        if (! is_array($rawCategoryIds)) {
            $rawCategoryIds = [$rawCategoryIds];
        }
        $categoryIds = array_values(array_unique(array_filter(
            array_map(static fn ($v): string => trim((string) $v), $rawCategoryIds),
            static fn (string $v): bool => $v === 'uncategorized'
                || $v === 'categorized'
                || (ctype_digit($v) && (int) $v > 0)
        )));

        $rawCategoryAllIds = $this->input('category_all_ids', []);
        if (! is_array($rawCategoryAllIds)) {
            $rawCategoryAllIds = [$rawCategoryAllIds];
        }
        $categoryAllIds = array_values(array_unique(array_filter(
            array_map(static fn ($v): string => trim((string) $v), $rawCategoryAllIds),
            static fn (string $v): bool => ctype_digit($v) && (int) $v > 0
        )));

        return [
            'keyword'          => trim((string) $this->input('keyword', '')),
            'category_id'      => $categoryIds,
            'category_all_ids' => $categoryAllIds,
            'brand_id'        => trim((string) $this->input('brand_id', '')),
            'product_type'    => $productType,
            'generic_id'      => trim((string) $this->input('generic_id', '')),
            'product_form_id' => trim((string) $this->input('product_form_id', '')),
            'warehouse_id'    => trim((string) $this->input('warehouse_id', '')),
            'stock_status'    => trim((string) $this->input('stock_status', '')),
            'stock_min'       => trim((string) $this->input('stock_min', '')),
            'stock_max'       => trim((string) $this->input('stock_max', '')),
            'price_min'       => trim((string) $this->input('price_min', '')),
            'price_max'       => trim((string) $this->input('price_max', '')),
            'has_offer'       => trim((string) $this->input('has_offer', '')),
            'status'          => trim((string) $this->input('status', '')),
            'status_2'        => trim((string) $this->input('status_2', '')),
            'cold_chain'      => trim((string) $this->input('cold_chain', '')),
            'flag'            => trim((string) $this->input('flag', '')),
            'date_from'       => trim((string) $this->input('date_from', '')),
            'date_to'         => trim((string) $this->input('date_to', '')),
            'sort'            => $sort,
        ];
    }

    public function perPage(int $default = 25): int
    {
        $perPage = (int) ($this->input('per_page') ?: $default);

        return in_array($perPage, self::ALLOWED_PER_PAGE, true) ? $perPage : $default;
    }

    public function activeAdvancedFilterCount(): int
    {
        $filters = $this->filters();
        $count = 0;

        foreach (self::ADVANCED_FILTER_KEYS as $key) {
            if (($filters[$key] ?? '') !== '') {
                $count++;
            }
        }

        return $count;
    }

    public function hasActiveFilters(): bool
    {
        $filters = $this->filters();

        foreach ($filters as $key => $value) {
            if ($key === 'sort') {
                if ($value !== 'id_desc') {
                    return true;
                }
                continue;
            }

            if ($key === 'product_type') {
                if ($value !== '1') {
                    return true;
                }
                continue;
            }

            if (is_array($value)) {
                if ($value !== []) {
                    return true;
                }
                continue;
            }

            if ($value !== '') {
                return true;
            }
        }

        return $this->filled('per_page') && (int) $this->input('per_page') !== 25;
    }
}
