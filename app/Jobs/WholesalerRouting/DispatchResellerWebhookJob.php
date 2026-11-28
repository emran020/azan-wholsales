<?php

declare(strict_types=1);

namespace App\Jobs\WholesalerRouting;

use App\Models\WholesalerRouting\ApiLog;
use App\Models\WholesalerRouting\RoutedOrder;
use App\Services\WholesalerRouting\ApiLogService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Throwable;

class DispatchResellerWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;
    public int $timeout = 30;
    /** @var array<int, int> */
    public array $backoff = [10, 30, 120, 600, 1800];

    public function __construct(
        public readonly string $routedOrderId,
        public readonly string $event = 'order.status_updated',
    ) {
        $this->onQueue((string) config('wholesaler-routing.queues.webhooks', 'reseller_webhooks'));
    }

    public function handle(ApiLogService $apiLogs): void
    {
        $order = RoutedOrder::query()->with('reseller')->find($this->routedOrderId);
        $webhookUrl = (string) ($order?->reseller?->webhook_url ?? '');
        if (! $order || $webhookUrl === '') {
            return;
        }

        $payload = [
            'event' => $this->event,
            'site' => config('wholesaler-routing.site_name', 'satronga.com'),
            'order_id' => $order->id,
            'reseller_order_id' => $order->reseller_order_id,
            'status' => $order->status,
            'tracking_number' => $order->tracking_number,
            'carrier' => $order->carrier,
            'is_split' => $order->is_split,
            'updated_at' => $order->updated_at?->toIso8601String(),
        ];

        $rawJson = json_encode($payload, JSON_UNESCAPED_SLASHES) ?: '{}';
        $secret = (string) ($order->reseller->webhook_secret ?? '');
        $headers = [
            'Content-Type' => 'application/json',
            'X-Satronga-Event' => $this->event,
        ];
        if ($secret !== '') {
            $headers['X-Satronga-Signature'] = 'sha256='.hash_hmac('sha256', $rawJson, $secret);
        }

        $start = microtime(true);
        try {
            $response = Http::timeout(15)->withHeaders($headers)->withBody($rawJson, 'application/json')->post($webhookUrl);
            $apiLogs->record(
                direction: ApiLog::DIRECTION_OUTBOUND,
                channel: 'reseller_webhook',
                method: 'POST',
                endpoint: $webhookUrl,
                statusCode: $response->status(),
                executionTimeMs: (int) round((microtime(true) - $start) * 1000),
                actorId: (string) $order->reseller_id,
                correlationId: $order->id,
                requestHeaders: $headers,
                requestPayload: $payload,
                responsePayload: $response->json() ?? ['body' => mb_substr($response->body(), 0, 500)],
            );

            if (! $response->successful()) {
                throw new \RuntimeException("Reseller webhook returned HTTP {$response->status()}");
            }
        } catch (Throwable $e) {
            $apiLogs->record(
                direction: ApiLog::DIRECTION_OUTBOUND,
                channel: 'reseller_webhook',
                method: 'POST',
                endpoint: $webhookUrl,
                statusCode: 0,
                executionTimeMs: (int) round((microtime(true) - $start) * 1000),
                actorId: (string) $order->reseller_id,
                correlationId: $order->id,
                requestPayload: $payload,
                responsePayload: ['error' => $e->getMessage()],
            );

            throw $e;
        }
    }
}
