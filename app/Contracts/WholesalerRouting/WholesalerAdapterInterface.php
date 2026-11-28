<?php

declare(strict_types=1);

namespace App\Contracts\WholesalerRouting;

use App\Data\WholesalerRouting\WholesalerCatalogItemData;
use App\Data\WholesalerRouting\WholesalerOrderPayload;
use App\Data\WholesalerRouting\WholesalerOrderResult;
use App\Data\WholesalerRouting\WholesalerStatusResult;
use App\Data\WholesalerRouting\WholesalerStockUpdateData;
use App\Models\WholesalerRouting\Wholesaler;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;

interface WholesalerAdapterInterface
{
    /**
     * @return iterable<WholesalerCatalogItemData>
     */
    public function fetchCatalog(Wholesaler $wholesaler, ?CarbonInterface $updatedSince = null): iterable;

    /**
     * @param array<int, string> $wholesalerSkus
     * @return array<string, array{stock: int, price: float|null}>
     */
    public function fetchStock(Wholesaler $wholesaler, array $wholesalerSkus): array;

    public function placeOrder(Wholesaler $wholesaler, WholesalerOrderPayload $payload): WholesalerOrderResult;

    public function fetchOrderStatus(Wholesaler $wholesaler, string $wholesalerOrderId): WholesalerStatusResult;

    public function cancelOrder(Wholesaler $wholesaler, string $wholesalerOrderId): bool;

    public function verifyWebhook(Wholesaler $wholesaler, Request $request): bool;

    /**
     * @return array<int, WholesalerStockUpdateData>
     */
    public function parseWebhook(Wholesaler $wholesaler, Request $request): array;
}
