<?php

namespace App\Http\Controllers\Pos\Concerns;

trait ResolvesSalePrice
{
    /**
     * Resolve the unit (base) price for a product given the warehouse and
     * website context.
     *
     *  - warehouse 1 + web 2   => price_2
     *  - warehouse 1 + web 1   => price
     *  - warehouse 2, 3, 4     => price_2
     *
     * Falls back to the other price column when the chosen one is null/empty.
     */
    protected function resolveUnitPrice($price, $price2, $warehouseId, $webId)
    {
        $price  = ($price  === null || $price  === '') ? null : (float) $price;
        $price2 = ($price2 === null || $price2 === '') ? null : (float) $price2;
        $warehouseId = (int) $warehouseId;
        $webId = (int) $webId;

        if ($warehouseId === 1) {
            if ($webId === 2) {
                return $price2 ?? $price ?? 0;
            }

            return $price ?? $price2 ?? 0;
        }

        return $price2 ?? $price ?? 0;
    }

    /**
     * Resolve the applicable sale price for a product/quantity, honouring tier
     * pricing, offer prices and special (per-website) prices.
     */
    protected function resolveSalePrice($product, $qty, $type, $webId, $today, $warehouseId = null)
    {
        /** ---------------- TIER PRICING ---------------- */
        $tierQty3 = $product->tier_quantity_three ?? null;
        $tierPrice3 = $product->tier_price_three ?? null;
        if (!empty($tierQty3) && $qty >= $tierQty3 && $tierPrice3 !== null) {
            return $tierPrice3;
        }

        $tierQty2 = $product->tier_quantity_two ?? null;
        $tierPrice2 = $product->tier_price_two ?? null;
        if (!empty($tierQty2) && $qty >= $tierQty2 && $tierPrice2 !== null) {
            return $tierPrice2;
        }

        $tierQty1 = $product->tier_quantity_one ?? null;
        $tierPrice1 = $product->tier_price_one ?? null;
        if (!empty($tierQty1) && $qty >= $tierQty1 && $tierPrice1 !== null) {
            return $tierPrice1;
        }

        $todaydatetime = now()->format('Y-m-d H:i:s');

        /** ---------------- OFFER PRICE ---------------- */
        $offerStart = $product->offer_start_date ?? null;
        $offerEnd   = $product->offer_end_date ?? null;
        $offerPrice = (float)($product->offer_price ?? 0);

        $offerValidSa = (
            $offerPrice > 0 &&
            !empty($offerStart) &&
            !empty($offerEnd) &&
            $offerStart <= $today &&
            $offerEnd >= $today
        );

        $offerStart2 = $product->offer_start_date_2 ?? null;
        $offerEnd2   = $product->offer_end_date_2 ?? null;
        $offerPrice2 = (float)($product->offer_price_2 ?? 0);

        $offerValidEu = (
            $offerPrice2 > 0 &&
            !empty($offerStart2) &&
            !empty($offerEnd2) &&
            $offerStart2 <= $today &&
            $offerEnd2 >= $today
        );

        $specialOfferValid = false;

        $spEuPrice = (float)($product->special_price_eu ?? 0);
        $spEuStart = $product->special_price_start_date_eu ?? null;
        $spEuEnd   = $product->special_price_end_date_eu ?? null;

        $spShPrice = (float)($product->special_price_sh ?? 0);
        $spShStart = $product->special_price_start_date_sh ?? null;
        $spShEnd   = $product->special_price_end_date_sh ?? null;

        if ($warehouseId == 1 && $webId == 2) {
            $specialOfferValid = (
                $spEuPrice > 0 &&
                !empty($spEuEnd) &&
                !empty($spEuStart) &&
                $spEuEnd >= $todaydatetime &&
                $spEuStart <= $todaydatetime
            );
        } else if ($warehouseId == 1 && $webId == 1) {
            $specialOfferValid = (
                $spShPrice > 0 &&
                !empty($spShEnd) &&
                !empty($spShStart) &&
                $spShEnd >= $todaydatetime &&
                $spShStart <= $todaydatetime
            );
        }

        if ($specialOfferValid) {
            if ($warehouseId == 1 && $webId == 2) {
                return $spEuPrice;
            } else if ($warehouseId == 1 && $webId == 1) {
                return $spShPrice;
            }
        }

        if ($warehouseId == 1 && $webId == 1 && $offerValidSa) {
            return $offerPrice;
        }

        if ($warehouseId == 1 && $webId == 2 && $offerValidEu) {
            return $offerPrice2;
        }

        if ($warehouseId != 1) {
            if ($offerValidSa) {
                return $offerPrice;
            }
            if ($offerValidEu) {
                return $offerPrice2;
            }
        }

        /** ---------------- NORMAL PRICE ---------------- */
        if ($webId == 2) {
            return $product->price_2 ?? $product->price ?? 0;
        }

        return $product->price ?? 0;
    }
}
