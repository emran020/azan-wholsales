<?php

declare(strict_types=1);

namespace App\Jobs\Daraz;

use EurasiaCore\Models\Daraz\DarazAccount;
use EurasiaCore\Services\Daraz\DarazProductSyncService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncDarazStockJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;
    public array $backoff = [10, 30, 120, 300];

    public function __construct(
        public readonly int $productId,
        public readonly ?int $newQuantity = null
    ) {
        $this->onQueue('daraz_sync');
    }

    public function handle(DarazProductSyncService $syncService): void
    {
        $accounts = DarazAccount::where('is_active', true)
            ->where('auto_sync_stock', true)
            ->get();

        foreach ($accounts as $account) {
            $syncService->syncStock($account, $this->productId, $this->newQuantity);
        }
    }
}
