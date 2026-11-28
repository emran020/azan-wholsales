<?php

declare(strict_types=1);

namespace App\Traits;

use App\Models\Product;
use App\Repositories\Contracts\ActivityLogRepositoryInterface;
use App\Services\ActivityLog\RecordActivityLog;
use Illuminate\Container\Container;

trait RecordsProductActivity
{
    private const PRODUCT_ACTIVITY_LOG_NAME = 'product';

    private const PRODUCT_MEDIA_FIELDS = [
        'feature_image',
        'image',
        'manual',
        'documents',
        'thumbnail',
        'gallery',
        'video',
    ];

    protected function resolveRecordActivity(?RecordActivityLog $recordActivity = null): ?RecordActivityLog
    {
        if ($recordActivity !== null) {
            return $recordActivity;
        }

        return Container::getInstance()?->bound(ActivityLogRepositoryInterface::class)
            ? app(RecordActivityLog::class)
            : null;
    }

    protected function recordProductCreated(Product $product, array $extra = []): void
    {
        $fresh = $product->fresh() ?? $product;
        $typeLabel = $this->productTypeLabel($fresh);
        $identifier = $this->productIdentifier($fresh);

        $this->recordActivity?->__invoke(
            event: 'created',
            description: "{$typeLabel} [{$identifier}] was created",
            subject: $fresh,
            logName: self::PRODUCT_ACTIVITY_LOG_NAME,
            attributes: $this->productSnapshot($fresh),
            extra: $this->productExtraContext($fresh, $extra),
        );
    }

    /**
     * @param array<string, mixed> $beforeSnapshot
     */
    protected function recordProductUpdated(Product $product, array $beforeSnapshot, array $extra = []): void
    {
        $fresh = $product->fresh() ?? $product;
        $diff = RecordActivityLog::diff(
            $beforeSnapshot,
            $this->productSnapshot($fresh),
            ['updated_by'],
        );

        if ($diff['attributes'] === []) {
            return;
        }

        $typeLabel = $this->productTypeLabel($fresh);
        $identifier = $this->productIdentifier($fresh);

        $this->recordActivity?->__invoke(
            event: 'updated',
            description: "{$typeLabel} [{$identifier}] was updated",
            subject: $fresh,
            logName: self::PRODUCT_ACTIVITY_LOG_NAME,
            old: $diff['old'],
            attributes: $diff['attributes'],
            extra: $this->productExtraContext($fresh, $extra),
        );
    }

    /**
     * @param array<string, mixed> $snapshot
     */
    protected function recordProductDeleted(Product $product, array $snapshot, array $extra = []): void
    {
        $typeLabel = $this->productTypeLabel($product);
        $identifier = $this->productIdentifier($product);

        $this->recordActivity?->__invoke(
            event: 'deleted',
            description: "{$typeLabel} [{$identifier}] was deleted",
            subject: $product,
            logName: self::PRODUCT_ACTIVITY_LOG_NAME,
            old: $snapshot,
            extra: $this->productExtraContext($product, $extra),
        );
    }

    protected function recordProductStatusChanged(
        Product $product,
        string $column,
        int $oldStatus,
        int $newStatus,
        array $extra = [],
    ): void {
        $typeLabel = $this->productTypeLabel($product);
        $identifier = $this->productIdentifier($product);
        $channel = $column === 'status_2' ? 'Eurasia' : 'Savers Pharma';
        $statusLabel = $newStatus === 1 ? 'Published' : 'Unpublished';

        $this->recordActivity?->__invoke(
            event: 'status_changed',
            description: "{$typeLabel} [{$identifier}] {$channel} status changed to {$statusLabel}",
            subject: $product,
            logName: self::PRODUCT_ACTIVITY_LOG_NAME,
            old: [$column => $oldStatus],
            attributes: [$column => $newStatus],
            extra: $this->productExtraContext($product, $extra),
        );
    }

    /**
     * @param array<string, mixed> $oldImage
     */
    protected function recordProductImageDeleted(?Product $product, array $oldImage, ?int $productId = null): void
    {
        $typeLabel = $product ? $this->productTypeLabel($product) : 'Product';
        $identifier = $product
            ? $this->productIdentifier($product)
            : ($productId !== null ? "#{$productId}" : 'Unknown');

        $extra = $product
            ? $this->productExtraContext($product)
            : array_filter(['product_id' => $productId], static fn (mixed $v): bool => $v !== null);

        $this->recordActivity?->__invoke(
            event: 'image_deleted',
            description: "{$typeLabel} [{$identifier}] image was deleted",
            subject: $product,
            logName: self::PRODUCT_ACTIVITY_LOG_NAME,
            old: $oldImage,
            extra: $extra,
            subjectType: $product ? null : Product::class,
            subjectId: $product ? null : $productId,
        );
    }

    /**
     * Capture product attributes along with categories, per-warehouse prices,
     * group/combo child products, and S3 media keys for accurate auditing.
     *
     * @return array<string, mixed>
     */
    protected function productSnapshot(Product $product): array
    {
        $snapshot = $product->getAttributes();

        try {
            $categoryIds = $product->categories()
                ->pluck('categories.id')
                ->map(static fn (mixed $id): int => (int) $id)
                ->unique()
                ->sort()
                ->values()
                ->all();

            if ($categoryIds !== []) {
                $snapshot['category_ids'] = $categoryIds;
            }
        } catch (\Throwable) {
            // Optional relation in isolated schemas.
        }

        try {
            $prices = $product->productPrices()
                ->orderBy('warehouse_id')
                ->orderBy('id')
                ->get();

            foreach ($prices as $price) {
                $prefix = 'warehouse_' . (int) $price->warehouse_id;

                $snapshot["{$prefix}.price"] = $this->normalizeNumericValue($price->price);
                $snapshot["{$prefix}.price_2"] = $this->normalizeNumericValue($price->price_2);
                $snapshot["{$prefix}.offer_price"] = $this->normalizeNumericValue($price->offer_price);
                $snapshot["{$prefix}.offer_price_2"] = $this->normalizeNumericValue($price->offer_price_2);
                $snapshot["{$prefix}.quantity"] = (int) ($price->quantity ?? 0);

                $optionalDates = [
                    'offer_start_date',
                    'offer_end_date',
                    'offer_start_date_2',
                    'offer_end_date_2',
                    'special_price_start_date_sh',
                    'special_price_end_date_sh',
                    'special_price_start_date_eu',
                    'special_price_end_date_eu',
                ];
                foreach ($optionalDates as $dateField) {
                    $normalized = $this->normalizeOptionalDate($price->{$dateField} ?? null);
                    if ($normalized !== null) {
                        $snapshot["{$prefix}.{$dateField}"] = $normalized;
                    }
                }

                $optionalDecimals = [
                    'tier_price_one',
                    'tier_price_two',
                    'tier_price_three',
                    'special_price_sh',
                    'special_price_eu',
                ];
                foreach ($optionalDecimals as $decimalField) {
                    $val = $price->{$decimalField} ?? null;
                    if ($val !== null && $val !== '' && (float) $val != 0.0) {
                        $snapshot["{$prefix}.{$decimalField}"] = $this->normalizeNumericValue($val);
                    }
                }

                $optionalInts = [
                    'tier_quantity_one',
                    'tier_quantity_two',
                    'tier_quantity_three',
                ];
                foreach ($optionalInts as $intField) {
                    $val = (int) ($price->{$intField} ?? 0);
                    if ($val !== 0) {
                        $snapshot["{$prefix}.{$intField}"] = $val;
                    }
                }
            }
        } catch (\Throwable) {
            // Optional relation in isolated schemas.
        }

        if ((int) $product->product_type === 2) {
            try {
                $groupProductIds = $product->groupProducts()
                    ->pluck('product_id')
                    ->map(static fn (mixed $id): int => (int) $id)
                    ->unique()
                    ->sort()
                    ->values()
                    ->all();

                if ($groupProductIds !== []) {
                    $snapshot['group_product_ids'] = $groupProductIds;
                }
            } catch (\Throwable) {
                // Optional relation in isolated schemas.
            }
        }

        if ((int) $product->product_type === 3) {
            try {
                $comboItems = $product->comboProducts()
                    ->orderBy('product_id')
                    ->get()
                    ->map(static fn ($item): array => [
                        'product_id'     => (int) $item->product_id,
                        'offer_quantity' => (int) ($item->offer_quantity ?? 0),
                    ])
                    ->values()
                    ->all();

                if ($comboItems !== []) {
                    $snapshot['combo_items'] = $comboItems;
                }
            } catch (\Throwable) {
                // Optional relation in isolated schemas.
            }
        }

        try {
            $files = $product->files()
                ->whereIn('entity_field', self::PRODUCT_MEDIA_FIELDS)
                ->where(static function ($q): void {
                    $q->whereNull('file_format')
                        ->orWhere('file_format', 'image');
                })
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['entity_field', 's3_key']);

            $grouped = [];
            foreach ($files as $file) {
                $grouped[(string) $file->entity_field][] = (string) $file->s3_key;
            }

            foreach (self::PRODUCT_MEDIA_FIELDS as $field) {
                if (! isset($grouped[$field])) {
                    continue;
                }

                $keys = array_values(array_unique($grouped[$field]));
                $snapshot["media.{$field}"] = count($keys) === 1 ? $keys[0] : $keys;
            }
        } catch (\Throwable) {
            // Optional files table in isolated schemas.
        }

        return $snapshot;
    }

    protected function productTypeLabel(Product $product): string
    {
        return match ((int) $product->product_type) {
            2       => 'Group Product',
            3       => 'Combo Product',
            4       => 'Medicine Product',
            default => 'Product',
        };
    }

    protected function productTypeSlug(Product $product): string
    {
        return match ((int) $product->product_type) {
            2       => 'group',
            3       => 'combo',
            4       => 'medicine',
            default => 'single',
        };
    }

    protected function productIdentifier(Product $product): string
    {
        $name = trim((string) ($product->name ?? ''));
        $sku = trim((string) ($product->sku ?? ''));

        if ($name !== '' && $sku !== '') {
            return "{$name} ({$sku})";
        }

        if ($name !== '') {
            return $name;
        }

        if ($sku !== '') {
            return $sku;
        }

        return "#{$product->id}";
    }

    /**
     * @return array<string, mixed>
     */
    protected function productExtraContext(Product $product, array $extra = []): array
    {
        return array_merge(
            array_filter([
                'product_type' => $this->productTypeSlug($product),
                'sku'          => $product->sku ?: null,
            ], static fn (mixed $v): bool => $v !== null && $v !== ''),
            $extra,
        );
    }

    private function normalizeNumericValue(mixed $value): float|int
    {
        if ($value === null || $value === '') {
            return 0;
        }

        $float = (float) $value;

        return floor($float) === $float ? (int) $float : $float;
    }

    private function normalizeOptionalDate(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $str = trim((string) $value);

        if ($str === '' || $str === '0' || $str === '0000-00-00') {
            return null;
        }

        return $str;
    }
}
