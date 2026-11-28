<?php

namespace App\Services\Pos;

use App\Models\SystemSetting;

class ShippingChargeService
{
    /**
     * Only warehouse 1 is backed by the websites, so it is the only warehouse
     * that gets a shipping charge in POS (warehouse 2 and 3 always charge 0).
     */
    private const CHARGEABLE_WAREHOUSE_ID = 1;

    /**
     * system_settings is stored per website: 1 = Savers, 2 = Eurasia, 3 = Azan.
     */
    private const WEB_IDS = [1, 2, 3];

    /**
     * Dhaka district id, i.e. "inside" delivery.
     */
    private const INSIDE_DISTRICT_ID = 65;

    /**
     * Shipping charge for a POS customer selection.
     *
     * @param  int        $warehouseId  selected warehouse
     * @param  int|null   $districtId   delivery district (null = outside)
     * @param  int        $webId        selected website (1, 2 or 3)
     * @param  float|null $subTotal     cart sub total, used for free shipping
     * @return int
     */
    public function calculate(int $warehouseId, ?int $districtId, int $webId = 0, ?float $subTotal = null): int
    {
        if ($warehouseId !== self::CHARGEABLE_WAREHOUSE_ID) {
            return 0;
        }

        $settings = $this->settings($webId);

        if (!$settings) {
            return 0;
        }

        $isInside = $districtId === self::INSIDE_DISTRICT_ID;

        // Free shipping once the sub total reaches the threshold of the
        // selected website / delivery zone.
        $freeShippingThreshold = (float) ($isInside
            ? $settings->free_shipping_inside
            : $settings->free_shipping_outside);

        if ($subTotal !== null && $freeShippingThreshold > 0 && $subTotal >= $freeShippingThreshold) {
            return 0;
        }

        return (int) ($isInside
            ? $settings->shipping_inside
            : $settings->shipping_outside);
    }

    /**
     * Settings row for the selected website, with a fallback for rows that were
     * created before the web_id column was filled in.
     */
    private function settings(int $webId): ?SystemSetting
    {
        $settings = SystemSetting::whereIn('web_id', self::WEB_IDS);

        if (in_array($webId, self::WEB_IDS, true)) {
            $match = (clone $settings)->where('web_id', $webId)->first();

            if ($match) {
                return $match;
            }
        }

        return $settings->first() ?? SystemSetting::find(1);
    }
}
