<?php

declare(strict_types=1);

namespace App\Services\WholesalerRouting;

use App\Data\WholesalerRouting\WholesalerCatalogItemData;
use App\Models\WholesalerRouting\MasterProduct;
use App\Models\WholesalerRouting\ProductDedupReview;
use App\Models\WholesalerRouting\Wholesaler;
use App\Models\WholesalerRouting\WholesalerProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductDeduplicationService
{
    public function __construct(
        private readonly StockLedgerService $ledger,
    ) {
    }

    /**
     * Ingests a single wholesaler catalog item via 3-tier deduplication:
     * 1. Existing (wholesaler_id, wholesaler_sku) or exact UPC/EAN/MPN
     * 2. Local product_id / SKU bridge
     * 3. Fuzzy title + brand analysis -> review queue or auto-create Master SKU
     *
     * @return array{action: string, master_product: ?MasterProduct, review: ?ProductDedupReview}
     */
    public function ingest(Wholesaler $wholesaler, WholesalerCatalogItemData $item, ?string $syncRef = null): array
    {
        // Tier 0: Already mapped for this wholesaler
        $existingMapping = WholesalerProduct::query()
            ->where('wholesaler_id', $wholesaler->id)
            ->where('wholesaler_sku', $item->wholesalerSku)
            ->first();

        if ($existingMapping) {
            $this->updateMapping($existingMapping, $item, $syncRef);

            return [
                'action' => 'updated',
                'master_product' => $existingMapping->masterProduct,
                'review' => null,
            ];
        }

        // Tier 1: Exact unique identifier match (UPC/EAN, MPN, or bridged local product_id)
        $master = $this->findExactMaster($item);
        if ($master) {
            $this->createMapping($wholesaler, $master, $item, $syncRef);

            return [
                'action' => 'matched_exact',
                'master_product' => $master,
                'review' => null,
            ];
        }

        // Tier 2: Fuzzy title & brand similarity
        [$bestCandidate, $bestScore] = $this->findFuzzyCandidate($item);
        $autoThreshold = (float) config('wholesaler-routing.deduplication.fuzzy_auto_match_score', 95.0);
        $reviewThreshold = (float) config('wholesaler-routing.deduplication.fuzzy_review_min_score', 65.0);

        if ($bestCandidate && $bestScore >= $autoThreshold) {
            $this->createMapping($wholesaler, $bestCandidate, $item, $syncRef);

            return [
                'action' => 'matched_fuzzy_auto',
                'master_product' => $bestCandidate,
                'review' => null,
            ];
        }

        if ($bestCandidate && $bestScore >= $reviewThreshold) {
            $review = ProductDedupReview::updateOrCreate(
                [
                    'wholesaler_id' => $wholesaler->id,
                    'wholesaler_sku' => $item->wholesalerSku,
                ],
                [
                    'incoming_title' => $item->title,
                    'incoming_upc_ean' => $this->normalizeCode($item->upcEan),
                    'incoming_brand' => $item->brandName,
                    'incoming_price' => $item->wholesalePrice,
                    'incoming_stock' => $item->currentStock,
                    'suggested_master_product_id' => $bestCandidate->id,
                    'confidence_score' => $bestScore,
                    'status' => ProductDedupReview::STATUS_PENDING,
                    'raw_payload' => $item->rawMetadata,
                ]
            );

            return [
                'action' => 'queued_review',
                'master_product' => null,
                'review' => $review,
            ];
        }

        // Tier 3: Create brand-new Master Product
        if (! config('wholesaler-routing.deduplication.auto_create_master_sku', true)) {
            $review = ProductDedupReview::updateOrCreate(
                [
                    'wholesaler_id' => $wholesaler->id,
                    'wholesaler_sku' => $item->wholesalerSku,
                ],
                [
                    'incoming_title' => $item->title,
                    'incoming_upc_ean' => $this->normalizeCode($item->upcEan),
                    'incoming_brand' => $item->brandName,
                    'incoming_price' => $item->wholesalePrice,
                    'incoming_stock' => $item->currentStock,
                    'suggested_master_product_id' => $bestCandidate?->id,
                    'confidence_score' => $bestScore,
                    'status' => ProductDedupReview::STATUS_PENDING,
                    'raw_payload' => $item->rawMetadata,
                ]
            );

            return [
                'action' => 'queued_review',
                'master_product' => null,
                'review' => $review,
            ];
        }

        $master = $this->createMasterProduct($item);
        $this->createMapping($wholesaler, $master, $item, $syncRef);

        return [
            'action' => 'created_master',
            'master_product' => $master,
            'review' => null,
        ];
    }

    public function resolveReview(ProductDedupReview $review, string $decision, ?string $masterProductId = null): ?MasterProduct
    {
        return DB::transaction(function () use ($review, $decision, $masterProductId): ?MasterProduct {
            $wholesaler = $review->wholesaler;

            if ($decision === 'reject') {
                $review->forceFill([
                    'status' => ProductDedupReview::STATUS_REJECTED,
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                ])->save();

                return null;
            }

            $item = new WholesalerCatalogItemData(
                wholesalerSku: $review->wholesaler_sku,
                title: $review->incoming_title,
                wholesalePrice: (float) $review->incoming_price,
                currentStock: (int) $review->incoming_stock,
                upcEan: $review->incoming_upc_ean,
                brandName: $review->incoming_brand,
                rawMetadata: $review->raw_payload ?? [],
            );

            if ($decision === 'link') {
                $targetId = $masterProductId ?: $review->suggested_master_product_id;
                $master = MasterProduct::query()->findOrFail($targetId);
                $this->createMapping($wholesaler, $master, $item, 'dedup_review:'.$review->id);

                $review->forceFill([
                    'suggested_master_product_id' => $master->id,
                    'status' => ProductDedupReview::STATUS_LINKED,
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                ])->save();

                return $master;
            }

            $master = $this->createMasterProduct($item);
            $this->createMapping($wholesaler, $master, $item, 'dedup_review:'.$review->id);

            $review->forceFill([
                'suggested_master_product_id' => $master->id,
                'status' => ProductDedupReview::STATUS_CREATED_NEW,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ])->save();

            return $master;
        });
    }

    private function findExactMaster(WholesalerCatalogItemData $item): ?MasterProduct
    {
        if ($item->localProductId !== null) {
            $byLocal = MasterProduct::query()->where('product_id', $item->localProductId)->first();
            if ($byLocal) {
                return $byLocal;
            }
        }

        $upc = $this->normalizeCode($item->upcEan);
        if ($upc !== null) {
            $byUpc = MasterProduct::query()->where('upc_ean', $upc)->first();
            if ($byUpc) {
                return $byUpc;
            }
        }

        $mpn = $this->normalizeCode($item->mpn);
        if ($mpn !== null) {
            $byMpn = MasterProduct::query()->where('mpn', $mpn)->first();
            if ($byMpn) {
                return $byMpn;
            }
        }

        return MasterProduct::query()->where('master_sku', strtoupper($item->wholesalerSku))->first();
    }

    /**
     * @return array{0: ?MasterProduct, 1: float}
     */
    private function findFuzzyCandidate(WholesalerCatalogItemData $item): array
    {
        $normalizedIncoming = $this->normalizeTitle($item->title);
        if ($normalizedIncoming === '') {
            return [null, 0.0];
        }

        $tokens = array_values(array_filter(explode(' ', $normalizedIncoming), fn (string $t) => strlen($t) >= 3));
        $firstToken = $tokens[0] ?? '';

        $candidates = MasterProduct::query()
            ->when($item->brandId !== null, fn ($q) => $q->where('brand_id', $item->brandId))
            ->when($firstToken !== '', fn ($q) => $q->where('title', 'like', '%'.$firstToken.'%'))
            ->limit(50)
            ->get();

        $best = null;
        $bestScore = 0.0;

        foreach ($candidates as $candidate) {
            $score = $this->similarityScore($normalizedIncoming, $this->normalizeTitle($candidate->title));
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $candidate;
            }
        }

        return [$best, round($bestScore, 2)];
    }

    public function similarityScore(string $a, string $b): float
    {
        if ($a === '' || $b === '') {
            return 0.0;
        }
        if ($a === $b) {
            return 100.0;
        }

        similar_text($a, $b, $charPct);

        $setA = array_unique(array_filter(explode(' ', $a)));
        $setB = array_unique(array_filter(explode(' ', $b)));
        $union = count(array_unique(array_merge($setA, $setB)));
        $jaccardPct = $union > 0 ? (count(array_intersect($setA, $setB)) / $union) * 100 : 0.0;

        return ($charPct * 0.5) + ($jaccardPct * 0.5);
    }

    private function createMasterProduct(WholesalerCatalogItemData $item): MasterProduct
    {
        $masterSku = $this->generateMasterSku($item);

        return MasterProduct::create([
            'product_id' => $item->localProductId,
            'master_sku' => $masterSku,
            'title' => $item->title,
            'description' => $item->description,
            'brand_id' => $item->brandId,
            'category_id' => $item->categoryId,
            'upc_ean' => $this->normalizeCode($item->upcEan),
            'mpn' => $this->normalizeCode($item->mpn),
            'base_price' => $item->wholesalePrice,
            'total_available_stock' => max(0, $item->currentStock),
            'currency' => (string) config('wholesaler-routing.routing.default_currency', 'BDT'),
            'is_active' => true,
        ]);
    }

    private function createMapping(Wholesaler $wholesaler, MasterProduct $master, WholesalerCatalogItemData $item, ?string $syncRef): WholesalerProduct
    {
        $wp = WholesalerProduct::create([
            'wholesaler_id' => $wholesaler->id,
            'master_product_id' => $master->id,
            'wholesaler_sku' => $item->wholesalerSku,
            'wholesaler_title' => $item->title,
            'current_stock' => 0,
            'reserved_stock' => 0,
            'wholesale_price' => $item->wholesalePrice,
            'previous_wholesale_price' => $item->wholesalePrice,
            'is_active' => true,
            'raw_metadata' => $item->rawMetadata,
            'last_synced_at' => now(),
        ]);

        $this->ledger->syncStock($wp, $item->currentStock, $syncRef, 'sync_job', 'Initial catalog sync');

        return $wp;
    }

    private function updateMapping(WholesalerProduct $wp, WholesalerCatalogItemData $item, ?string $syncRef): void
    {
        $oldPrice = (float) $wp->wholesale_price;
        $wp->forceFill([
            'wholesaler_title' => $item->title,
            'previous_wholesale_price' => $oldPrice !== $item->wholesalePrice ? $oldPrice : $wp->previous_wholesale_price,
            'wholesale_price' => $item->wholesalePrice,
            'raw_metadata' => $item->rawMetadata ?: $wp->raw_metadata,
            'last_synced_at' => now(),
        ])->save();

        $this->ledger->syncStock($wp, $item->currentStock, $syncRef);
    }

    private function generateMasterSku(WholesalerCatalogItemData $item): string
    {
        $prefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) ($item->brandName ?: 'STR')));
        $prefix = substr($prefix ?: 'STR', 0, 4);
        $base = 'MSKU-'.$prefix.'-'.strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $item->wholesalerSku), 0, 12));

        $candidate = $base;
        $i = 1;
        while (MasterProduct::withTrashed()->where('master_sku', $candidate)->exists()) {
            $candidate = $base.'-'.strtoupper(Str::random(4));
            if (++$i > 10) {
                $candidate = 'MSKU-'.strtoupper(Str::random(10));
                break;
            }
        }

        return $candidate;
    }

    private function normalizeCode(?string $code): ?string
    {
        $clean = strtoupper(trim((string) $code));

        return $clean === '' ? null : $clean;
    }

    private function normalizeTitle(string $title): string
    {
        $lower = strtolower($title);
        $clean = preg_replace('/[^a-z0-9\s]/', ' ', $lower) ?? $lower;

        return trim(preg_replace('/\s+/', ' ', $clean) ?? $clean);
    }
}
