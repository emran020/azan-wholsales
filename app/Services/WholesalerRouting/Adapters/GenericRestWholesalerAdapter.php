<?php

declare(strict_types=1);

namespace App\Services\WholesalerRouting\Adapters;

use App\Contracts\WholesalerRouting\WholesalerAdapterInterface;
use App\Data\WholesalerRouting\WholesalerCatalogItemData;
use App\Data\WholesalerRouting\WholesalerOrderPayload;
use App\Data\WholesalerRouting\WholesalerOrderResult;
use App\Data\WholesalerRouting\WholesalerStatusResult;
use App\Data\WholesalerRouting\WholesalerStockUpdateData;
use App\Models\WholesalerRouting\ApiLog;
use App\Models\WholesalerRouting\Wholesaler;
use App\Services\WholesalerRouting\ApiLogService;
use Carbon\CarbonInterface;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Throwable;

class GenericRestWholesalerAdapter implements WholesalerAdapterInterface
{
    public function __construct(
        private readonly ApiLogService $apiLogs,
    ) {
    }

    public function fetchCatalog(Wholesaler $wholesaler, ?CarbonInterface $updatedSince = null): iterable
    {
        $baseUrl = rtrim((string) $wholesaler->api_base_url, '/');
        if ($baseUrl === '') {
            return [];
        }

        $endpoint = $baseUrl.'/products';
        $query = $updatedSince ? ['updated_since' => $updatedSince->toIso8601String()] : [];
        $start = microtime(true);

        try {
            $response = $this->client($wholesaler)->get($endpoint, $query);
            $latency = (int) round((microtime(true) - $start) * 1000);
            $json = $response->json() ?? [];

            $this->apiLogs->record(
                direction: ApiLog::DIRECTION_OUTBOUND,
                channel: 'wholesaler_sync',
                method: 'GET',
                endpoint: $endpoint,
                statusCode: $response->status(),
                executionTimeMs: $latency,
                actorId: $wholesaler->id,
                requestPayload: $query,
                responsePayload: is_array($json) ? $json : ['raw' => $response->body()],
            );

            if (! $response->successful()) {
                return [];
            }

            $items = $json['data'] ?? $json['products'] ?? (array_is_list($json) ? $json : []);
            $out = [];
            foreach ($items as $row) {
                if (! is_array($row) || empty($row['sku'])) {
                    continue;
                }
                $out[] = new WholesalerCatalogItemData(
                    wholesalerSku: (string) $row['sku'],
                    title: (string) ($row['title'] ?? $row['name'] ?? $row['sku']),
                    wholesalePrice: (float) ($row['wholesale_price'] ?? $row['price'] ?? 0),
                    currentStock: max(0, (int) ($row['current_stock'] ?? $row['stock'] ?? $row['quantity'] ?? 0)),
                    upcEan: isset($row['upc_ean']) ? (string) $row['upc_ean'] : (isset($row['barcode']) ? (string) $row['barcode'] : null),
                    mpn: isset($row['mpn']) ? (string) $row['mpn'] : null,
                    brandName: isset($row['brand']) ? (string) $row['brand'] : null,
                    description: isset($row['description']) ? (string) $row['description'] : null,
                    rawMetadata: $row,
                );
            }

            return $out;
        } catch (Throwable $e) {
            $this->apiLogs->record(
                direction: ApiLog::DIRECTION_OUTBOUND,
                channel: 'wholesaler_sync',
                method: 'GET',
                endpoint: $endpoint,
                statusCode: 0,
                executionTimeMs: (int) round((microtime(true) - $start) * 1000),
                actorId: $wholesaler->id,
                requestPayload: $query,
                responsePayload: ['error' => $e->getMessage()],
            );

            return [];
        }
    }

    public function fetchStock(Wholesaler $wholesaler, array $wholesalerSkus): array
    {
        $baseUrl = rtrim((string) $wholesaler->api_base_url, '/');
        if ($baseUrl === '' || $wholesalerSkus === []) {
            return [];
        }

        $endpoint = $baseUrl.'/stock';
        $payload = ['skus' => array_values($wholesalerSkus)];
        $start = microtime(true);

        try {
            $response = $this->client($wholesaler)->post($endpoint, $payload);
            $json = $response->json() ?? [];

            $this->apiLogs->record(
                direction: ApiLog::DIRECTION_OUTBOUND,
                channel: 'wholesaler_sync',
                method: 'POST',
                endpoint: $endpoint,
                statusCode: $response->status(),
                executionTimeMs: (int) round((microtime(true) - $start) * 1000),
                actorId: $wholesaler->id,
                requestPayload: $payload,
                responsePayload: is_array($json) ? $json : null,
            );

            if (! $response->successful()) {
                return [];
            }

            $out = [];
            foreach (($json['data'] ?? $json) as $row) {
                if (is_array($row) && ! empty($row['sku'])) {
                    $out[(string) $row['sku']] = [
                        'stock' => max(0, (int) ($row['stock'] ?? $row['quantity'] ?? 0)),
                        'price' => isset($row['price']) ? (float) $row['price'] : null,
                    ];
                }
            }

            return $out;
        } catch (Throwable $e) {
            return [];
        }
    }

    public function placeOrder(Wholesaler $wholesaler, WholesalerOrderPayload $payload): WholesalerOrderResult
    {
        $baseUrl = rtrim((string) $wholesaler->api_base_url, '/');
        $endpoint = $baseUrl.'/orders';
        $body = [
            'reference_order_id' => $payload->routedOrderId,
            'external_order_id' => $payload->resellerOrderId,
            'items' => [
                [
                    'sku' => $payload->wholesalerSku,
                    'quantity' => $payload->quantity,
                    'expected_unit_cost' => $payload->expectedUnitCost,
                ],
            ],
            'shipping_address' => $payload->shippingAddress,
        ];

        $start = microtime(true);

        try {
            $response = $this->client($wholesaler)->post($endpoint, $body);
            $latency = (int) round((microtime(true) - $start) * 1000);
            $json = $response->json();
            $raw = is_array($json) ? $json : ['body' => $response->body()];

            $this->apiLogs->record(
                direction: ApiLog::DIRECTION_OUTBOUND,
                channel: 'wholesaler_order',
                method: 'POST',
                endpoint: $endpoint,
                statusCode: $response->status(),
                executionTimeMs: $latency,
                actorId: $wholesaler->id,
                correlationId: $payload->routedOrderId,
                requestPayload: $body,
                responsePayload: $raw,
            );

            if ($response->successful()) {
                return new WholesalerOrderResult(
                    success: true,
                    wholesalerOrderId: (string) ($raw['order_id'] ?? $raw['id'] ?? $raw['data']['order_id'] ?? ''),
                    trackingNumber: isset($raw['tracking_number']) ? (string) $raw['tracking_number'] : null,
                    carrier: isset($raw['carrier']) ? (string) $raw['carrier'] : null,
                    httpStatus: $response->status(),
                    latencyMs: $latency,
                    rawResponse: $raw,
                );
            }

            $errorCode = match (true) {
                $response->status() === 409 => 'OUT_OF_STOCK',
                $response->status() === 401 || $response->status() === 403 => 'AUTH_ERROR',
                $response->status() === 429 => 'RATE_LIMITED',
                $response->status() >= 500 => 'HTTP_5XX',
                default => 'HTTP_'.$response->status(),
            };

            return new WholesalerOrderResult(
                success: false,
                errorCode: $errorCode,
                errorMessage: (string) ($raw['message'] ?? 'Wholesaler rejected order.'),
                httpStatus: $response->status(),
                latencyMs: $latency,
                rawResponse: $raw,
            );
        } catch (Throwable $e) {
            $latency = (int) round((microtime(true) - $start) * 1000);
            $this->apiLogs->record(
                direction: ApiLog::DIRECTION_OUTBOUND,
                channel: 'wholesaler_order',
                method: 'POST',
                endpoint: $endpoint,
                statusCode: 0,
                executionTimeMs: $latency,
                actorId: $wholesaler->id,
                correlationId: $payload->routedOrderId,
                requestPayload: $body,
                responsePayload: ['error' => $e->getMessage()],
            );

            return new WholesalerOrderResult(
                success: false,
                errorCode: 'TIMEOUT',
                errorMessage: $e->getMessage(),
                httpStatus: 0,
                latencyMs: $latency,
                rawResponse: ['error' => $e->getMessage()],
            );
        }
    }

    public function fetchOrderStatus(Wholesaler $wholesaler, string $wholesalerOrderId): WholesalerStatusResult
    {
        $baseUrl = rtrim((string) $wholesaler->api_base_url, '/');
        if ($baseUrl === '') {
            return new WholesalerStatusResult(found: false);
        }

        $endpoint = $baseUrl.'/orders/'.urlencode($wholesalerOrderId);
        $start = microtime(true);

        try {
            $response = $this->client($wholesaler)->get($endpoint);
            $json = $response->json() ?? [];

            $this->apiLogs->record(
                direction: ApiLog::DIRECTION_OUTBOUND,
                channel: 'wholesaler_order',
                method: 'GET',
                endpoint: $endpoint,
                statusCode: $response->status(),
                executionTimeMs: (int) round((microtime(true) - $start) * 1000),
                actorId: $wholesaler->id,
                responsePayload: is_array($json) ? $json : null,
            );

            if (! $response->successful()) {
                return new WholesalerStatusResult(found: false);
            }

            return new WholesalerStatusResult(
                found: true,
                status: isset($json['status']) ? strtoupper((string) $json['status']) : null,
                trackingNumber: isset($json['tracking_number']) ? (string) $json['tracking_number'] : null,
                carrier: isset($json['carrier']) ? (string) $json['carrier'] : null,
                rawResponse: is_array($json) ? $json : [],
            );
        } catch (Throwable $e) {
            return new WholesalerStatusResult(found: false);
        }
    }

    public function cancelOrder(Wholesaler $wholesaler, string $wholesalerOrderId): bool
    {
        $baseUrl = rtrim((string) $wholesaler->api_base_url, '/');
        if ($baseUrl === '' || ! $wholesaler->supports_cancel) {
            return false;
        }

        try {
            return $this->client($wholesaler)
                ->post($baseUrl.'/orders/'.urlencode($wholesalerOrderId).'/cancel')
                ->successful();
        } catch (Throwable) {
            return false;
        }
    }

    public function verifyWebhook(Wholesaler $wholesaler, Request $request): bool
    {
        $secret = (string) ($wholesaler->webhook_secret ?? '');
        if ($secret === '') {
            return false;
        }

        $provided = (string) ($request->header('X-Webhook-Signature') ?: $request->header('X-Signature'));
        if ($provided === '') {
            return false;
        }

        $provided = str_starts_with($provided, 'sha256=') ? substr($provided, 7) : $provided;
        $expected = hash_hmac('sha256', $request->getContent(), $secret);

        return hash_equals($expected, $provided);
    }

    public function parseWebhook(Wholesaler $wholesaler, Request $request): array
    {
        $payload = $request->all();
        $items = $payload['items'] ?? (isset($payload['sku']) ? [$payload] : []);
        $updates = [];

        foreach ($items as $row) {
            if (! is_array($row) || empty($row['sku'])) {
                continue;
            }
            $updates[] = new WholesalerStockUpdateData(
                wholesalerSku: (string) $row['sku'],
                currentStock: max(0, (int) ($row['current_stock'] ?? $row['stock'] ?? $row['quantity'] ?? 0)),
                wholesalePrice: isset($row['wholesale_price'])
                    ? (float) $row['wholesale_price']
                    : (isset($row['price']) ? (float) $row['price'] : null),
            );
        }

        return $updates;
    }

    private function client(Wholesaler $wholesaler): PendingRequest
    {
        $creds = is_array($wholesaler->api_credentials) ? $wholesaler->api_credentials : [];
        $timeout = (int) config('wholesaler-routing.routing.http_timeout_seconds', 15);

        $headers = ['Accept' => 'application/json'];
        if (! empty($creds['api_key'])) {
            $headers['X-API-KEY'] = (string) $creds['api_key'];
        }
        if (! empty($creds['api_secret'])) {
            $headers['X-API-SECRET'] = (string) $creds['api_secret'];
        }
        if (! empty($creds['bearer_token'])) {
            $headers['Authorization'] = 'Bearer '.$creds['bearer_token'];
        }

        return Http::timeout($timeout)->withHeaders($headers);
    }
}
