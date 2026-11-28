<?php

namespace App\Services\MedicinePurchase;

class MedicinePurchasePackaging
{
    public static function unitsPerPack(?int $packSize, ?string $unit): int
    {
        return $packSize > 1 && ! in_array(strtolower(trim($unit ?? '')), ['strip', 'strips'], true)
            ? $packSize : 1;
    }

    public static function snapshot(int $quantity, float $tp, ?int $packSize, ?int $boxSize, ?string $unit): array
    {
        $unitsPerPack = self::unitsPerPack($packSize, $unit);
        $stripEnabled = $unitsPerPack > 1;

        // Product box_size counts packs/strips; snapshots store base units per box.
        $boxSize = $boxSize > 0 ? $boxSize * ($stripEnabled ? $packSize : 1) : $boxSize;

        return [
            'unit' => $unit,
            'pack_size' => $packSize,
            'box_size' => $boxSize,
            // Paid quantities only; free quantity is recorded separately on the item.
            'box_qty' => $boxSize > 0 ? round($quantity / $boxSize, 3) : null,
            'strip_qty' => $stripEnabled ? round($quantity / $packSize, 3) : null,
            'box_tp' => $boxSize > 0 ? round($tp * $boxSize, 2) : null,
            'strip_tp' => $stripEnabled ? round($tp * $packSize, 2) : null,
        ];
    }
}
