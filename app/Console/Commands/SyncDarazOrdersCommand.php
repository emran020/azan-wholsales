<?php

declare(strict_types=1);

namespace App\Console\Commands;

use EurasiaCore\Models\Daraz\DarazAccount;
use EurasiaCore\Services\Daraz\DarazOrderSyncService;
use Illuminate\Console\Command;

class SyncDarazOrdersCommand extends Command
{
    protected $signature = 'daraz:sync-orders {--account= : Specific Daraz account ID}';
    protected $description = 'Fetch new Daraz Seller Panel orders and send them to our panel via POST /api/orders/store';

    public function handle(DarazOrderSyncService $orderSyncService): int
    {
        $query = DarazAccount::where('is_active', true)->where('auto_sync_orders', true);
        if ($this->option('account')) {
            $query->where('id', (int) $this->option('account'));
        }

        foreach ($query->get() as $account) {
            $res = $orderSyncService->syncRecentOrders($account);
            $this->info("Account #{$account->id}: synced=" . ($res['synced'] ?? 0) . ', failed=' . ($res['failed'] ?? 0));
        }

        return self::SUCCESS;
    }
}
