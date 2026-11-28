<?php

declare(strict_types=1);

namespace App\Console\Commands\WholesalerRouting;

use App\Jobs\WholesalerRouting\SyncWholesalerCatalogJob;
use App\Models\WholesalerRouting\Wholesaler;
use Illuminate\Console\Command;

class SyncWholesalersCommand extends Command
{
    protected $signature = 'wholesaler:sync {--wholesaler= : Specific wholesaler UUID or slug} {--full : Ignore last_synced_at and pull full catalog} {--sync : Run synchronously instead of dispatching queue jobs}';

    protected $description = 'Sync product catalog & stock from active wholesalers';

    public function handle(): int
    {
        $target = $this->option('wholesaler');
        $full = (bool) $this->option('full');
        $syncNow = (bool) $this->option('sync');

        $query = Wholesaler::query()->where('status', Wholesaler::STATUS_ACTIVE);

        if ($target) {
            $query->where(fn ($q) => $q->where('id', $target)->orWhere('slug', $target));
        }

        $wholesalers = $query->get();
        $dispatched = 0;

        foreach ($wholesalers as $wholesaler) {
            if (! $target && $wholesaler->sync_interval_minutes === 0) {
                continue;
            }
            if (! $target && $wholesaler->last_synced_at && $wholesaler->last_synced_at->gt(now()->subMinutes($wholesaler->sync_interval_minutes))) {
                continue;
            }

            if ($syncNow) {
                SyncWholesalerCatalogJob::dispatchSync($wholesaler->id, $full);
            } else {
                SyncWholesalerCatalogJob::dispatch($wholesaler->id, $full);
            }
            $dispatched++;
        }

        $this->info("Processed/dispatched sync for {$dispatched} wholesaler(s).");

        return self::SUCCESS;
    }
}
