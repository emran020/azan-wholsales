<?php

declare(strict_types=1);

namespace App\Jobs\WholesalerRouting;

use App\Models\WholesalerRouting\Wholesaler;
use App\Services\WholesalerRouting\Adapters\WholesalerAdapterManager;
use App\Services\WholesalerRouting\ProductDeduplicationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class SyncWholesalerCatalogJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;
    /** @var array<int, int> */
    public array $backoff = [30, 120, 300];

    public function __construct(
        public readonly string $wholesalerId,
        public readonly bool $fullSync = false,
    ) {
        $this->onQueue((string) config('wholesaler-routing.queues.sync', 'wholesaler_sync'));
    }

    public function handle(
        WholesalerAdapterManager $adapters,
        ProductDeduplicationService $deduplication,
    ): void {
        $wholesaler = Wholesaler::query()->find($this->wholesalerId);
        if (! $wholesaler || ! $wholesaler->isActive()) {
            return;
        }

        $adapter = $adapters->resolve($wholesaler);
        $since = $this->fullSync ? null : $wholesaler->last_synced_at;
        $batchRef = 'sync:'.Str::uuid()->toString();

        foreach ($adapter->fetchCatalog($wholesaler, $since) as $item) {
            $deduplication->ingest($wholesaler, $item, $batchRef);
        }

        $wholesaler->forceFill(['last_synced_at' => now()])->save();
    }
}
