<?php

declare(strict_types=1);

namespace App\Jobs\Daraz;

use EurasiaCore\Models\Daraz\DarazAccount;
use EurasiaCore\Models\Daraz\DarazProductMapping;
use EurasiaCore\Services\Daraz\DarazProductSyncService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BulkRecalculateDarazPricesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public array $backoff = [15, 60, 180];

    public function __construct(public readonly int $accountId)
    {
        $this->onQueue('daraz_sync');
    }

    public function handle(DarazProductSyncService $syncService): void
    {
        $account = DarazAccount::find($this->accountId);
        if (!$account || !$account->is_active) {
            return;
        }

        DarazProductMapping::where('daraz_account_id', $account->id)
            ->where('sync_status', DarazProductMapping::STATUS_SYNCED)
            ->orderBy('id')
            ->chunkById(50, function ($mappings) use ($account, $syncService) {
                foreach ($mappings as $m) {
                    $syncService->syncPrice($account, (int) $m->product_id, true);
                }
            });
    }
}
