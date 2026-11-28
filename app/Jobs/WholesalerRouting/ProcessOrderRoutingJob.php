<?php

declare(strict_types=1);

namespace App\Jobs\WholesalerRouting;

use App\Models\WholesalerRouting\RoutedOrder;
use App\Services\WholesalerRouting\SmartOrderRoutingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessOrderRoutingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;
    /** @var array<int, int> */
    public array $backoff = [5, 15, 45];

    public function __construct(
        public readonly string $routedOrderId,
        public readonly bool $ignoreSlippage = false,
    ) {
        $this->onQueue((string) config('wholesaler-routing.queues.routing', 'order_routing'));
    }

    public function handle(SmartOrderRoutingService $router): void
    {
        $order = RoutedOrder::query()->find($this->routedOrderId);
        if (! $order) {
            return;
        }

        if (in_array($order->status, [RoutedOrder::STATUS_PLACED, RoutedOrder::STATUS_CANCELLED, RoutedOrder::STATUS_DELIVERED], true)) {
            return;
        }

        $router->route($order, $this->ignoreSlippage);
    }
}
