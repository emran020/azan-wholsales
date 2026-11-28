<?php

declare(strict_types=1);

namespace App\Data\WholesalerRouting;

final readonly class WholesalerOrderPayload
{
    /**
     * @param array<string, mixed> $shippingAddress
     * @param array<string, mixed> $metadata
     */
    public function __construct(
        public string $routedOrderId,
        public string $resellerOrderId,
        public string $wholesalerSku,
        public int $quantity,
        public float $expectedUnitCost,
        public array $shippingAddress,
        public array $metadata = [],
    ) {
    }
}
