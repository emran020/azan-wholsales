<?php

declare(strict_types=1);

namespace App\Services\WholesalerRouting;

use App\Models\Reseller;
use App\Models\WholesalerRouting\MasterProduct;
use Illuminate\Support\Facades\Cache;

class ResellerPricingService
{
    public function calculatePrice(Reseller $reseller, float $baseWholesalePrice): float
    {
        $marginType = strtoupper((string) ($reseller->margin_type ?: 'PERCENTAGE'));
        $marginValue = (float) ($reseller->margin_value ?? $reseller->reseller_percentage ?? 0);

        if ($marginType === 'FIXED') {
            return round(max(0, $baseWholesalePrice + $marginValue), 2);
        }

        return round(max(0, $baseWholesalePrice * (1 + ($marginValue / 100))), 2);
    }

    /**
     * Caches a quoted price in Redis/Cache for the reseller's lock window (default 10m).
     *
     * @return array{base_wholesale_price: float, reseller_price: float, locked_at: string}
     */
    public function quoteAndLock(Reseller $reseller, MasterProduct $product): array
    {
        $base = (float) $product->base_price;
        $resellerPrice = $this->calculatePrice($reseller, $base);
        $ttlMinutes = max(1, (int) ($reseller->price_lock_minutes ?: config('wholesaler-routing.routing.default_price_lock_minutes', 10)));

        $quote = [
            'base_wholesale_price' => $base,
            'reseller_price' => $resellerPrice,
            'locked_at' => now()->toIso8601String(),
        ];

        Cache::put($this->lockKey($reseller->id, $product->master_sku), $quote, now()->addMinutes($ttlMinutes));

        return $quote;
    }

    /**
     * @return array{base_wholesale_price: float, reseller_price: float, locked_at: string}
     */
    public function resolveQuote(Reseller $reseller, MasterProduct $product): array
    {
        $cached = Cache::get($this->lockKey($reseller->id, $product->master_sku));
        if (is_array($cached) && isset($cached['base_wholesale_price'], $cached['reseller_price'])) {
            return $cached;
        }

        return $this->quoteAndLock($reseller, $product);
    }

    public function slippagePercent(float $quotedCost, float $liveCost): float
    {
        if ($quotedCost <= 0.0) {
            return 0.0;
        }

        return round((($liveCost - $quotedCost) / $quotedCost) * 100, 2);
    }

    public function exceedsSlippage(Reseller $reseller, float $quotedCost, float $liveCost): bool
    {
        $maxSlippage = (float) ($reseller->max_slippage_percent ?? config('wholesaler-routing.routing.default_max_slippage_percent', 2.0));

        return $this->slippagePercent($quotedCost, $liveCost) > $maxSlippage;
    }

    private function lockKey(int $resellerId, string $masterSku): string
    {
        return "reseller:price_lock:{$resellerId}:{$masterSku}";
    }
}
