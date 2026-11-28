<?php

namespace App\Services\MedicinePurchase;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Redis;

/**
 * Per-user autosaved draft of the medicine purchase form, kept in Redis like
 * the general purchase cart so a reload or a failed submit never loses the
 * invoice being typed in.
 */
class MedicinePurchaseDraftService
{
    private const TTL_SECONDS = 12 * 3600;
    private const MAX_ITEMS = 500;

    private const HEADER_FIELDS = [
        'purchase_date', 'reference_no', 'warehouse_id', 'supplier_id', 'status',
        'mpo_discount_type', 'mpo_discount_value', 'paid', 'payment_gateway',
        'transaction_id', 'payment_term', 'due_date', 'note',
        'bulk_vat_percent', 'bulk_f_discount_percent', 'bulk_vat_on_free',
    ];

    private const ITEM_FIELDS = [
        'product_id', 'batch_no', 'exp_date', 'box', 'quantity', 'free_qty', 'tp',
        'r_discount', 'f_discount_percent', 'vat_percent', 'vat_on_free',
    ];

    public function key(): string
    {
        return 'medicine_purchase:draft:' . auth()->id();
    }

    /**
     * @return array{header: array, items: array<int, array>, saved_at: ?string}
     */
    public function get(): array
    {
        $draft = json_decode((string) Redis::get($this->key()), true);

        return [
            'header' => $draft['header'] ?? [],
            'items' => $draft['items'] ?? [],
            'saved_at' => $draft['saved_at'] ?? null,
        ];
    }

    public function save(array $header, array $items): string
    {
        $cleanItems = [];
        foreach (array_slice($items, 0, self::MAX_ITEMS) as $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            if ($productId > 0) {
                $cleanItems[$productId] = $this->scalars(Arr::only($item, self::ITEM_FIELDS));
            }
        }

        $savedAt = now()->toDateTimeString();

        Redis::setex($this->key(), self::TTL_SECONDS, json_encode([
            'header' => $this->scalars(Arr::only($header, self::HEADER_FIELDS)),
            'items' => $cleanItems,
            'saved_at' => $savedAt,
        ]));

        return $savedAt;
    }

    public function clear(): void
    {
        Redis::del($this->key());
    }

    private function scalars(array $values): array
    {
        return array_map(
            fn ($value) => is_scalar($value) ? mb_substr((string) $value, 0, 255) : null,
            $values
        );
    }
}
