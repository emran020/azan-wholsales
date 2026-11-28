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

class ImportDarazProductsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;
    public array $backoff = [15, 60, 180];

    public function __construct(
        public readonly int $accountId,
        public readonly array $productIds
    ) {
        $this->onQueue('daraz_sync');
    }

    public function handle(DarazProductSyncService $syncService): void
    {
        $account = DarazAccount::find($this->accountId);
        if (!$account || !$account->is_active) {
            return;
        }

        foreach ($this->productIds as $index => $productId) {
            $syncService->importProduct($account, (int) $productId);
            if ($index > 0) {
                usleep(200000); // 200ms pacing to avoid Daraz API rate limits
            }
        }
    }
}
