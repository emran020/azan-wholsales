<?php

declare(strict_types=1);

namespace App\Data\WholesalerRouting;

final readonly class WholesalerCatalogItemData
{
    /**
     * @param array<string, mixed> $rawMetadata
     */
    public function __construct(
        public string $wholesalerSku,
        public string $title,
        public float $wholesalePrice,
        public int $currentStock,
        public ?string $upcEan = null,
        public ?string $mpn = null,
        public ?string $brandName = null,
        public ?int $brandId = null,
        public ?int $categoryId = null,
        public ?string $description = null,
        public ?int $localProductId = null,
        public array $rawMetadata = [],
    ) {
    }
}
