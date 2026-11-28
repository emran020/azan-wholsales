<?php

declare(strict_types=1);

namespace App\Data\WholesalerRouting;

final readonly class WholesalerStockUpdateData
{
    public function __construct(
        public string $wholesalerSku,
        public int $currentStock,
        public ?float $wholesalePrice = null,
    ) {
    }
}
